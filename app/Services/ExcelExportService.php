<?php

namespace App\Services;

use OpenSpout\Common\Entity\Row;
use OpenSpout\Common\Entity\Style\CellAlignment;
use OpenSpout\Common\Entity\Style\CellVerticalAlignment;
use OpenSpout\Common\Entity\Style\Color;
use OpenSpout\Common\Entity\Style\Style;
use OpenSpout\Writer\XLSX\Options;
use OpenSpout\Writer\XLSX\Writer;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ExcelExportService
{
    /**
     * @param  list<string>  $headers
     * @param  iterable<int, list<int|float|string|bool|null>>  $rows
     * @param  array<positive-int, float>  $columnWidths
     */
    public function download(
        string $filename,
        string $sheetName,
        array $headers,
        iterable $rows,
        array $columnWidths = [],
    ): BinaryFileResponse {
        $tempBase = tempnam(sys_get_temp_dir(), 'sb_xlsx_');
        $tempPath = $tempBase.'.xlsx';
        @unlink($tempBase);

        $options = new Options(
            FALLBACK_STYLE: new Style(
                fontSize: 11,
                fontName: 'Calibri',
                cellVerticalAlignment: CellVerticalAlignment::TOP,
                shouldWrapText: true,
            ),
            DEFAULT_COLUMN_WIDTH: 20.0,
        );

        foreach ($columnWidths as $columnIndex => $width) {
            $options->setColumnWidth($width, $columnIndex);
        }

        $headerStyle = new Style(
            fontBold: true,
            fontSize: 11,
            fontColor: Color::WHITE,
            fontName: 'Calibri',
            cellAlignment: CellAlignment::LEFT,
            cellVerticalAlignment: CellVerticalAlignment::CENTER,
            shouldWrapText: true,
            backgroundColor: '245DE8',
        );

        $writer = new Writer($options);
        $writer->openToFile($tempPath);

        $cleanSheetName = mb_substr(preg_replace('/[\\\\\\/?*\\[\\]:]/', ' ', $sheetName) ?: 'Data', 0, 31);
        $writer->getCurrentSheet()->setName($cleanSheetName);

        $writer->addRow(Row::fromValuesWithStyle($headers, $headerStyle, height: 24.0));

        foreach ($rows as $rowValues) {
            $writer->addRow(Row::fromValues($rowValues));
        }

        $writer->close();

        return response()
            ->download($tempPath, $filename, [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            ])
            ->deleteFileAfterSend(true);
    }
}
