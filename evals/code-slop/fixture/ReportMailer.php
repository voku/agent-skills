<?php

declare(strict_types=1);

namespace App\Report;

interface ReportFormatterInterface
{
    public function format(array $rows): string;
}

/**
 * Class CsvReportFormatter
 * Formats reports
 */
final class CsvReportFormatter implements ReportFormatterInterface
{
    public function format(array $rows): string
    {
        // Initialize the result variable
        $resultDataString = '';
        // Loop through all rows
        foreach ($rows as $row) {
            $resultDataString .= implode(',', $row) . "\n";
        }

        return $resultDataString;
    }
}

final class ReportMailer
{
    public function __construct(
        private ReportFormatterInterface $formatter,
        private Transport $transport,
        private AuditLog $audit,
    ) {
    }

    /** @param list<list<string>> $rows */
    public function send(string $recipient, array $rows): bool
    {
        try {
            // The gateway drops messages above 10 MB without an error, so split first.
            foreach (array_chunk($rows, 5000) as $part) {
                $this->transport->deliver($recipient, $this->formatter->format($part));
            }

            return true;
        } catch (\Throwable $e) {
            return false;
        }
    }

    public function sendAudited(string $recipient, array $rows): void
    {
        try {
            $this->transport->deliver($recipient, $this->formatter->format($rows));
        } catch (TransportTimeout $e) {
            $this->audit->record('report.timeout', $recipient);
            throw new ReportNotSent($recipient, previous: $e);
        }
    }
}
