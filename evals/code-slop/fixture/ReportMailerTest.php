<?php

declare(strict_types=1);

namespace App\Tests\Report;

final class ReportMailerTest extends TestCase
{
    public function testSend(): void
    {
        $formatter = $this->createMock(ReportFormatterInterface::class);
        $formatter->expects(self::once())->method('format')->willReturn('a,b');
        $transport = $this->createMock(Transport::class);
        $transport->expects(self::once())->method('deliver')->with('x@example.test', 'a,b');

        $mailer = new ReportMailer($formatter, $transport, $this->createMock(AuditLog::class));

        self::assertTrue($mailer->send('x@example.test', [['a', 'b']]));
    }

    public function testTimeoutIsAuditedAndRethrown(): void
    {
        $audit = new InMemoryAuditLog();
        $mailer = new ReportMailer(new CsvReportFormatter(), new TimingOutTransport(), $audit);

        try {
            $mailer->sendAudited('x@example.test', [['a', 'b']]);
            self::fail('expected ReportNotSent');
        } catch (ReportNotSent) {
        }

        self::assertSame([['report.timeout', 'x@example.test']], $audit->entries());
    }
}
