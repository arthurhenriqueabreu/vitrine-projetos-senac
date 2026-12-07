<?php
function optimize_image(string $path,string $mime): string {
 if(!extension_loaded('gd'))throw new DomainException('Habilite a extensão GD do PHP.');
 $size=getimagesize($path);
 if(!$size || $size[0]<1 || $size[1]<1 || $size[0]*$size[1]>16000000)throw new DomainException('Imagem inválida ou maior que 16 megapixels.');
 $image=match($mime){'image/jpeg'=>imagecreatefromjpeg($path),'image/png'=>imagecreatefrompng($path),'image/webp'=>imagecreatefromwebp($path),default=>false};
 if(!$image)throw new DomainException('Não foi possível abrir a imagem.');
 $scale=min(1,1600/max($size[0],$size[1]));
 $out=imagecreatetruecolor(max(1,(int)round($size[0]*$scale)),max(1,(int)round($size[1]*$scale)));
 imagealphablending($out,false);imagesavealpha($out,true);
 imagecopyresampled($out,$image,0,0,0,0,imagesx($out),imagesy($out),$size[0],$size[1]);
 $name=bin2hex(random_bytes(16)).'.webp';
 if(!imagewebp($out,__DIR__.'/../storage/'.$name,82))throw new DomainException('Falha ao salvar imagem.');
 imagedestroy($image);imagedestroy($out);return $name;
}
