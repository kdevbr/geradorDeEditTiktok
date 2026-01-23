@echo off
rem SCRIPT PARA GERAR VIDEO COM FFMPEG

set /p INICIO_TEMPO="Digite o tempo de inicio do audio (em segundos): "
set /p DURACAO="Digite o tempo de duracao (em segundos): "

rem --- SINTAXE CORRIGIDA PARA SOMA ---
set /a DURACAO_TOTAL=%INICIO_TEMPO% + %DURACAO%
rem --------------------------------------

echo.
echo O video sera gerado a partir do segundo %INICIO_TEMPO% e tera uma duracao total de %DURACAO% segundos.

ffmpeg ^
-loop 1 -t %DURACAO_TOTAL% -i foto.png ^
-i audio.mp3 -ss %INICIO_TEMPO% ^
-filter_complex "[0:v]scale=736:980,eq=contrast=1.05:brightness=0.02,hue=s=1.05:h=5,fade=t=in:st=%INICIO_TEMPO%:d=3[edit]; [edit]subtitles=legenda.ass[outv]" ^
-map "[outv]" -map 1:a ^
-t %DURACAO% ^
-c:v h264_amf -quality balanced -b:v 6M ^
outQUALITY_AMD.mp4