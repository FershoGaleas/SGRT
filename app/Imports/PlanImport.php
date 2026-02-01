<?php

namespace App\Imports;

use App\Models\Plan;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithCalculatedFormulas;
use Maatwebsite\Excel\Concerns\WithStartRow;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use Carbon\Carbon;

class PlanImport implements ToModel, WithCalculatedFormulas, WithStartRow
{
    /**
     * @param array $row
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function startRow():int {
        return 2; // aqui estoy evitando que me agarre la primera columan por los titulos
    }
    public function model(array $row)
    {
        return new Plan([
            'concatenate' => $row[0],
            'deporte' => $row[1],
            'program' => $row[2],
            'style' => $row[3],
            'po' => $row[4],
            'fam' => $row[5],
            'comentarios' => $row[6],
            'fill' => $row[7],
            'type' => $row[8],
            'ud' => $row[9],
            'color1' => $row[10],
            'comment_reprogramation' => $row[11],
            'adjusted_promised_plotter' => $this->parseExcelDate($row[12]), // 👈 aquí usas el helper
            'status' => $row[13],
            'adjusted_wk' => $row[14],
            'promised_wk' => $row[15],
            'crd' => $this->parseExcelDate($row[16]),
            'adjusted_promised_sublimated' => $this->parseExcelDate($row[17]),
            'line' => $row[18],
            'wk' => $row[19],
            'cantidad_piezas' => $row[20],
            'ogac' => $row[21],
            'combo' => $row[22],
            'promised_date_plotter' => $this->parseExcelDate($row[23]),
            'promised_date_sublimated' => $this->parseExcelDate($row[24]),
            'customer_season' => $row[25],
            'priority_adh_plotter' => $row[26],
        ]);
    }


    /**
     * Convierte valores de Excel a fecha Y-m-d
     */
    private function parseExcelDate($value)
    {
        if (empty($value)) {
            return null;
        }

        if (is_numeric($value)) {
            return Date::excelToDateTimeObject($value)->format('Y-m-d');
        }

        if (strtotime($value)) {
            return Carbon::parse($value)->format('Y-m-d');
        }

        return null; // si no es fecha válida
    }
}
