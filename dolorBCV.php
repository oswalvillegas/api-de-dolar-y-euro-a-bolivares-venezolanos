<?php
function scrapeBCVStrong($url) {
    $ch = curl_init();
    
    curl_setopt_array($ch, [
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_USERAGENT => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
        CURLOPT_TIMEOUT => 30,
        CURLOPT_ENCODING => ''
    ]);
    
    $html = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($httpCode !== 200 || !$html) {
        return json_encode([
            'error' => 'No se pudo acceder al BCV',
            'http_code' => $httpCode,
            'url' => $url
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    }
    
    $dom = new DOMDocument();
    @$dom->loadHTML($html);
    $xpath = new DOMXPath($dom);
    
    // EXTRAER SOLO ETIQUETAS <td>
   $strongs = $xpath->query("//td[contains(@style, 'text-align: center; padding: 0.5%')]");
    
    $datos = [
        //'url' => $url, //url donde tomamos los datos que necesitamos
        'Titulo' =>'dolar y euro a bolivares venezolanos',
        'fecha_scrape' => date('Y-m-d H:i:s'),
        //'total_strongs' => $strongs->length, //conteo de elementos con los datos que necesito
        'monedas' => []
    ];
    $i=0;
    $monedas=['EUR','USD'];
    foreach ($strongs as $index => $strong) {
        $texto = trim($strong->textContent);
        if (!empty($texto )& ($index ==2 || $index ==4)) {

            $datos['monedas'][$monedas[$i]] =  strip_tags($texto);
            $i++;
        }

    }
    
    return json_encode($datos, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
}

// Ejecutar para BCV
$url = "https://www.banesco.com/informacion-de-interes/sistema-mercado-cambiario/";
header('Content-Type: application/json');
echo scrapeBCVStrong($url);
?>
