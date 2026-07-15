<?php

namespace App\Services\Rfid;

use DOMDocument;
use Illuminate\Support\Facades\Log;

class RfidXmlParser
{
    /**
     * Extracts complete XML frames from a TCP buffer and returns the RFID tags found.
     *
     * TCP is a byte stream. One socket read does not always equal one complete XML frame.
     * For this reason, a buffer is used to accumulate data until a full <frame>...</frame>
     * message is available.
     */
    public function extractTagsFromBuffer(string &$buffer): array
    {
        $tags = [];

        while (($start = strpos($buffer, '<frame')) !== false) {
            $end = strpos($buffer, '</frame>', $start);

            if ($end === false) {
                // There is no complete frame yet.
                break;
            }

            $frameLength = ($end - $start) + strlen('</frame>');
            $xmlFrame = substr($buffer, $start, $frameLength);

            // Remove the processed frame from the buffer.
            $buffer = substr($buffer, $start + $frameLength);

            $tags = array_merge($tags, $this->extractTagsFromXml($xmlFrame));
        }

        // Avoid unlimited growth if invalid data appears before the next frame.
        $firstFramePosition = strpos($buffer, '<frame');
        if ($firstFramePosition !== false && $firstFramePosition > 0) {
            $buffer = substr($buffer, $firstFramePosition);
        }

        return array_values(array_unique(array_filter($tags)));
    }

    /**
     * Extracts RFID tag identifiers from one XML frame.
     */
    private function extractTagsFromXml(string $xml): array
    {
        $tags = [];

        $previousUseErrors = libxml_use_internal_errors(true);

        $dom = new DOMDocument();

        if (!$dom->loadXML($xml)) {
            Log::warning('Invalid XML frame received from RFID reader', [
                'xml' => $xml,
            ]);

            libxml_clear_errors();
            libxml_use_internal_errors($previousUseErrors);

            return [];
        }

        $tagNodes = $dom->getElementsByTagName('tagID');

        foreach ($tagNodes as $tagNode) {
            $rawTag = trim($tagNode->nodeValue);

            if ($rawTag === '') {
                continue;
            }

            $tags[] = $this->convertTagId($rawTag);
        }

        libxml_clear_errors();
        libxml_use_internal_errors($previousUseErrors);

        return $tags;
    }

    /**
     * Converts the tagID from hexadecimal to readable ASCII when possible.
     */
    private function convertTagId(string $rawTag): string
    {
        $cleanTag = preg_replace('/\s+/', '', $rawTag);

        if ($cleanTag !== null && ctype_xdigit($cleanTag) && strlen($cleanTag) % 2 === 0) {
            $ascii = @hex2bin($cleanTag);

            if ($ascii !== false) {
                return trim(preg_replace('/[^\x20-\x7E]/', '', $ascii));
            }
        }

        return trim($rawTag);
    }
}