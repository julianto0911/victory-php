<?php
//watermark
	function watermark_image($path,$new_image_name,$image_show,$file){
		$image_path = $image_show; 
		move_uploaded_file($_FILES[''.$file.'']['tmp_name'], $path.$_FILES[''.$file.'']['name']);
		$oldimage_name=$path.$_FILES[''.$file.'']['name'];
		
		 
		list($owidth,$oheight) = getimagesize($oldimage_name);
		 
		$width = 2160; //ukuran output
		$height = ($width/$owidth)*$oheight; 
		 
		$im = imagecreatetruecolor($width, $height);
		$bgcolor = imagecolorallocate($im,255,255,255);
		imagefill($im, 0, 0, $bgcolor);
		 
		$info = getimagesize($oldimage_name);
		
		if ($info['mime'] == 'image/jpeg'){ 
			$image = imagecreatefromjpeg($oldimage_name); 
			$ext='.jpg';
		}
		elseif($info['mime'] == 'image/gif'){ 
			$image = imagecreatefromgif($oldimage_name); 
			$ext='.gif';
		}elseif($info['mime'] == 'image/png'){ 
			$image = imagecreatefrompng($oldimage_name); 
			$ext='.png';
		}
		
		imagecopyresampled($im, $image, 0, 0, 0, 0, $width, $height, $owidth, $oheight);
		$watermark = imagecreatefrompng($image_path);
		 
		list($w_width, $w_height) = getimagesize($image_path);        
		$pos_x = $width - $w_width; 
		$pos_y = $height - $w_height;
		imagecopy($im, $watermark, $pos_x, $pos_y, 0, 0, $w_width, $w_height);
	 
		if(imagejpeg($im, $path.$new_image_name, 100)){
			$data['status']=true;
		}else{
			$data['status']=false;
		}
		 
		imagedestroy($im);
		unlink($oldimage_name);
		$data['ext']=$ext;
		return $data;
	}
?>