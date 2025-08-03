<?php

        function validateUrl($url){
                if(str_starts_with($url, 'https://') || str_starts_with($url, 'http://')) return true;
                return false;
        }


        function qrCode_generator(){
                include('qrcode.php');

                $qr_text = filter_input(INPUT_POST, 'qrCode', FILTER_SANITIZE_STRING);

                if(validateUrl($qr_text)){
                        if(isset($_POST['qrCode']) || !empty($_POST['qrCode'])){
                        
                                $name = md5(time()) . 'png';
                                $file = "files/{$name}";
                                $options = [
                                        "w" => 250,
                                        "h" => 250
                                ];

                                $generator = new QRCode($qr_text, $options);

                                $qrCodegenerate = $generator->render_image();
                                imagepng($qrCodegenerate, $file);
                                imagedestroy($qrCodegenerate);

                                if($qrCodegenerate){
                                        echo "<p class='success-code'>";
                                        echo "QrCode gerado com sucesso!";
                                        echo "<a href='$file' target='_blank'> Clique aqui para visualizar o qrCode </a>";
                                        echo "</p>" ;
                                }else{
                                        echo "Ocorreu um erro ao gerar o qrCode, tente novamente!";
                                }
                        }
                
                }else{
                        echo "<p class='error-code'>Informe uma url válida para geração do qrCode</p>";
                }

        }

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="./styles/style.css">
        <title>Gerador de QR Code</title>
</head>
<body>
        <div class="container_init">
                <h1 class="title"> Gerador de QrCode </h1>
                        <form action="" method="POST" class="form-generate">
                                <label class="label_generate">
                                        <input  type="text" name="qrCode" placeholder="Informe o texto para gerar o qrCode" class="input_generate">
                                        <button type="submit" class="button_generate"> Gerar qrCode </button>
                                </label>
                        </form>
        <div class="link_generate_qrCode">
                <?= qrCode_generator(); ?>
        </div>
        </div>
       
</body>
</html>