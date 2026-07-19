Add-Type -AssemblyName System.Drawing
$img = [System.Drawing.Bitmap]::FromFile("c:\Users\Thinkpad\Desktop\calistung\public\assets\images\illustrations\gambar-anak.png")
$bmp = new-object System.Drawing.Bitmap $img
$img.Dispose()
$bmp.MakeTransparent([System.Drawing.Color]::White)
$bmp.Save("c:\Users\Thinkpad\Desktop\calistung\public\assets\images\illustrations\gambar-anak-alpha.png", [System.Drawing.Imaging.ImageFormat]::Png)
$bmp.Dispose()
Write-Host "Success"
