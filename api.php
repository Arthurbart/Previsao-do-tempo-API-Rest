<?php
if (isset($_POST['cidade'])) {
    $cidade =  urlencode($_POST['cidade']);
} else {
    $cidade = urlencode('Boa Vista do Burica');
}

class Api
{
    public static function get($cidade, $dia = 1)
    {
        $curl = curl_init();

        curl_setopt_array($curl, [
            CURLOPT_URL => "http://api.weatherapi.com/v1/forecast.json?key=" . API_KEY . "&q=" . $cidade . "&days=" . $dia,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "GET",
            CURLOPT_HTTPHEADER => [
                "Accept: */*",
            ],
        ]);

        $response = curl_exec($curl);
        $err = curl_error($curl);

        curl_close($curl);

        if ($err) {
            return [
                'status' => 'erro',
                'mensagem' => $err,
                'dados' => NULL
            ];
        } else {
            return [
                'status' => 'sucesso',
                'mensagem' => 'O Sistema de previsão do tempo está funcionando corretamente',
                'dados' => $response
            ];
        }
    }
}
