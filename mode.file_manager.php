<!-- files -->
<!-- AD: Administrador de archivos; AG: Administrador de archivos; AR: Administrador de archivos; AT: Dateimanager; BE: Gestionnaire de fichiers; BR: Gestor de arquivos; CH: Administrare Documentas; CL: Administrador de archivos; CN: 文件查找器; CO: Administrador de archivos; CU: Administrador de archivos; CY: Διαχειριστής Αρχείων; DD: Dateimanager; DE: Dateimanager; DR: Dateimanager; ES: Administrador de archivos; FR: Gestionnaire de fichiers; GR: Διαχειριστής Αρχείων; HE: Dateimanager; IN: फ़ाइल मैनेजर; IT: Gestore dell'archivio; JP: ファイル検索; KP:  파일 찾기; KR:  파일 찾기; LK: सञ्चिकाप्रबन्धकः; MC: Gestionnaire de fichiers; MD: Manager de fișiere; MX: Administrador de archivos; NP: ཡིག་ཆའི་དོ་དམ་པ།; PT: Gestor de arquivos; RO: Manager de fișiere; RU: Файловый менеджер; SM: Gestore dell'archivio; SP: Administrare Documentas; TR: Dosya yöneticisi; UA: Файловий менеджер; VA: Administrare Documentas -->
<?php $iconSize=30;
function processOutput($output,$request,$settings) {
    $index=[]; $bytes=0;
    $outputElements=(strpos($output,',')!==false)?explode(',',$output):[$output];
    foreach ($outputElements as $outputValue) {
        list($outputVal,$outputArg)=parseOutputValue($outputValue);
        $result=processOutputElement($outputVal,$outputArg,$request,$settings);
        $index=array_merge($index,$result['files']);
        $bytes+=$result['bytes'];
    } return ['index'=>$index,'bytes'=>$bytes];
}
function parseOutputValue($value) {
    if (strpos($value,':')!==false) {
        $parts = explode(':',$value,2);
        return [$parts[0],$parts[1]];
    } return [$value,null];
}
function processOutputElement($outputVal,$outputArg,$request,$settings) {
    $files=[]; $bytes=0; $path=$request['path'];
    if (file_exists($outputVal.'.package.json')) {
        $pkgFiles=pkgFiles($outputVal); if (count($pkgFiles)>1) {
            array_pop($pkgFiles);
        } if (file_exists($outputVal.'.collection.json')) {
            foreach ($pkgFiles as $file) {
                if (pathinfo($file,PATHINFO_EXTENSION)==='png') {
                    $parts=explode('.',$file);
                    if (count($parts)===4) {
                        if ($outputArg===null||$parts[1]===$outputArg) {
                            $files[]=$file;
                            $bytes+=filesize($path.'/'.$file);
                        }
                    }
                }
            }
        } else {
            foreach ($pkgFiles as $file) {
                $files[]=$file; $bytes+=filesize($path.'/'.$file);
            }
        }
    } elseif (isset($settings['collections'][$outputVal])) {
        $pattern=$path.'/*{'.$settings['collections'][$outputVal].'}*';
        $files=getMatchingFiles($pattern,$path);
        $bytes=calculateTotalSize($files,$path);
    } elseif ($outputVal==='/') {
        $files=getDirectories($path);
        $bytes=calculateTotalSize($files,$path);
    } else {
        $allFiles=str_replace($path.'/','',glob($path.'/*'));
        foreach ($allFiles as $file) {
            if (stripos($file,$outputVal)!==false) {
                $files[]=$file;
                $bytes+=filesize($path.'/'.$file);
            }
        }
    } return ['files'=>$files,'bytes'=>$bytes];
}
function getMatchingFiles($pattern,$path) {
    $files=str_replace($path.'/','',glob($pattern,GLOB_BRACE));
    return $files;
}
function getDirectories($path) {
    return str_replace($path.'/','',glob($path.'/*',GLOB_ONLYDIR));
}
function calculateTotalSize($files,$path) {
    $total=0; foreach ($files as $file) {
        $total+=filesize($path.'/'.$file);
    } return $total;
} $result=processOutput($request['output'],$request,$settings);
$index=$result['index']; $bytes=$result['bytes'];
if (!empty($index)) {
    natcasesort($index); array_unique($index);
    usort($index,function ($a,$b) {
        if ($a==$b) { return 0;
        } elseif (is_dir($a)&&is_dir($b)) {
            return strcmp($a,$b);
        } elseif (!is_dir($a)&&!is_dir($b)) {
            return strcmp($a,$b);
        } elseif (is_dir($a)) { return -1;
        } else { return 1; }
    });
} $searchFilesCount=(!empty($index))?count($index):0;
$searchFilesSize=sizestr($bytes,$settings['localization']['size'],$session['units']); ?>
<input type='hidden' id='profileFilesCount' value="<?=$searchFilesCount;?>">
<input type='hidden' id='profileFilesSize' value="<?=$searchFilesSize;?>">
<div class='customPanel' style="width:100%;height:15%;left:0px;top:0px;">
<p align='center' class='block'>
    <input type="text" id="searchBox" style="width:62%;" placeholder="<?=term("Search certain files in the directory",$settings,$session);?>" value="<?=$request['output'];?>" onkeydown="if (event.keyCode==13) {
        omniDisp(searchBox.value);
    } else if (event.keyCode==27) {
        document.getElementById('searchBox').value='';
    } else if (event.keyCode==8) {
        handleInput(this.value);
    } else if (event.keyCode==46) {
        handleInput(this.value);
    }" oninput="handleInput(this.value,true);">
    <input type="image" class="power" id="buttonSearch" onmouseover="soundButton();" src="<?=$prefix[3].'search.webp';?>" onclick="soundClick(); omniDisp(searchBox.value);">
    <input type="image" class="power" id="buttonFormBackspace" onmouseover="soundButton();" src="<?=$prefix[3].'backspace.webp';?>" onclick="soundClick(); searchBox.value=''; searchBox.focus();"></p>
</div>
<div class='customPanel' id='searchResults' style="width:100%;height:80%;left:0px;top:0px;overflow-y:scroll;">
<table style="width:100%;" id="table" class="wrapper">
<thead>
    <tr>
        <th style="width:8%;">
            <?=term('Icon',$settings,$session);?>
        </th>
        <th style="width:10%;">
            <a href="javascript:SortTable(1,'T');">
                <?=term('Name',$settings,$session);?>
            </a>
        </th>
        <th style="width:8%;">
            <a href="javascript:SortTable(2,'N');">
                <?=term('Size',$settings,$session);?>
            </a>
        </th>
        <th style="width:6%;">
            <?=term('Actions',$settings,$session);?>
        </th>
    </tr>
</thead>
<tbody>
<?php
foreach ($index as $key=>$value) {
    $mediaFileTitle=(path_root($request['path']))?path_trim($value):$value;
    $mediaFileExtension=pathinfo($mediaFileTitle,PATHINFO_EXTENSION);
    $mediaFileBasename=basename($mediaFileTitle,'.'.$mediaFileExtension);
    $mediaFilename=(path_root($request['path']))?'/'.path_trim($value):$request['path'].$value; $mediaFileSize=(is_dir($mediaFilename)&&path_rel($mediaFilename))?dir_size($mediaFilename):filesize($mediaFilename);
    $mediaFileSizeStr=sizestr($mediaFileSize,$settings['localization']['size'],$session['units']); if (is_dir($mediaFilename)) {
        $themedIcon=$themePrefix.'directory.webp'; $themedLink='javascript:soundClick();omniDir(%22'.$mediaFilename.'/%22);';
    } elseif (is_link($mediaFilename)) {
        $themedIcon=$themePrefix.'link.webp'; $themedLink='javascript:soundClick();omniDir(%22'.$mediaFilename.'/%22);';
    } else {
        if (in_array($mediaFileExtension,fileExt($settings['collections']['music']))) {
            $themedIcon=$themePrefix.'music.webp';
            $themedLink="javascript:soundClick();omniListen(%22".$mediaFilename."%22,true);";
        } elseif (in_array($mediaFileExtension,fileExt($settings['collections']['sound']))) {
            $themedIcon=$themePrefix.'audio.webp';
            $themedLink="javascript:soundClick();omniListen(%22".$mediaFilename."%22,true);";
        } elseif (in_array($mediaFileExtension,fileExt($settings['collections']['movie']))) {
            $themedIcon=$themePrefix.'movie.webp';
            $themedLink="javascript:soundClick();omniRead('media_player',%22".$mediaFilename."%22,'true');";
        } elseif (in_array($mediaFileExtension,fileExt($settings['collections']['video']))) {
            $themedIcon=$themePrefix.'video.webp';
            $themedLink="javascript:soundClick();omniRead('media_player',%22".$mediaFilename."%22,'true');";
        } elseif (in_array($mediaFileExtension,fileExt($settings['collections']['midi']))) {
            $themedIcon=$themePrefix.'midi.webp';
            $themedLink="javascript:soundClick();playMIDI(%22".$mediaFilename."%22);";
        } elseif (in_array($mediaFileExtension,fileExt($settings['collections']['image']))) {
            $themedIcon=(path_rel($mediaFilename))?$mediaFilename:$themePrefix.'image.webp';
            $themedLink=$themedIcon;
        } elseif (in_array($mediaFileExtension,fileExt($settings['collections']['font']))) {
            $themedIcon=$themePrefix.'font.webp';
            $themedLink="javascript:soundClick();omniRead('font_book',%22".$mediaFilename."%22,'true');";
        } elseif (in_array($mediaFileExtension,fileExt($settings['collections']['data']))) {
            $themedIcon=$themePrefix.'database.webp';
            $themedLink="javascript:soundClick();omniPath(%22".$mediaFilename."%22,'','false');";
        } elseif (in_array($mediaFileExtension,fileExt($settings['collections']['script']))) {
            $themedIcon=$themePrefix.'script.webp';
            $themedLink="javascript:soundClick();omniRead('text_editor',%22".$mediaFilename."%22,'false');";
        } elseif (in_array($mediaFileExtension,fileExt($settings['collections']['markdown']))) {
            $themedIcon=$themePrefix.'help.webp';
            $themedLink="javascript:soundClick();omniRead('text_editor',%22".$mediaFilename."%22,'false');";
        } elseif (in_array($mediaFileExtension,fileExt($settings['collections']['archive']))) {
            $themedIcon=$themePrefix.'archive.webp';
            $themedLink="javascript:soundClick();omniRead('text_editor',%22".$mediaFilename."%22,'true');";
        } elseif (in_array($mediaFileExtension,fileExt($settings['collections']['disk_image']))) {
            $themedIcon=$themePrefix.'disk.webp';
            $themedLink="javascript:soundClick();omniRead('text_editor',%22".$mediaFilename."%22,'true');";
        } elseif (in_array($mediaFileExtension,fileExt($settings['collections']['book']))) {
            $themedIcon=$themePrefix.'book.webp';
            $themedLink="javascript:soundClick();omniRead('text_editor',%22".$mediaFilename."%22,'true');";
        } elseif (in_array($mediaFileExtension,fileExt($settings['collections']['briefcase']))) {
            $themedIcon=$themePrefix.'briefcase.webp';
            $themedLink="javascript:soundClick();omniRead('text_editor',%22".$mediaFilename."%22,'true');";
        } elseif (in_array($mediaFileExtension,fileExt($settings['collections']['cabinet']))) {
            $themedIcon=$themePrefix.'cabinet.webp';
            $themedLink="javascript:soundClick();omniRead('text_editor',%22".$mediaFilename."%22,'true');";
        } else {
            $themedIcon=$themePrefix.'text.webp';
            $themedLink="javascript:soundClick();omniRead('text_editor',%22".$mediaFilename."%22,'false');";
        }
    } ?><tr>
        <td>
            <a href="<?=$themedIcon;?>">
                <img style="width:<?=$iconSize;?>%;" class="thumb" src="<?=$themedIcon;?>" loading="lazy" onmouseover="soundButton();">
            </a>
        </td>
        <td>
            <a href="<?=$themedLink;?>"><?=$mediaFileTitle;?></a>
        </td>
        <td><?=$mediaFileSizeStr;?></td>
        <td>
            <p align='center' class='block'>
                <?php if ((is_dir($mediaFilename))&&(!is_link($mediaFilename))) { ?>
                    <input type="image" name="<?=$mediaFilename;?>" onmouseover="soundButton();" class="power" onclick="soundClick(); omniPath(this.name,'','true');" src="<?=$prefix[3].'info.webp';?>">
                    <input type="image" name="<?=$mediaFilename;?>" onmouseover="soundButton();" class="power" onclick="soundClick(); omniRead('text_editor',this.name,'true');" src="<?=$prefix[3].'text.webp';?>">
                <?php } else {
                    if (in_array($mediaFileExtension,fileExt($settings['collections']['music'].','.$settings['collections']['sound']))) { ?>
                        <input type="image" name="<?=$mediaFilename;?>" onmouseover="soundButton();" class="power" onclick="soundClick(); omniListen(this.name);" src="<?=$prefix[3].'play.webp';?>">
                        <input type="image" name="<?=$mediaFilename;?>" onmouseover="soundButton();" class="power" onclick="soundClick(); omniPause();" src="<?=$prefix[3].'pause.webp';?>">
		    <?php } elseif (in_array($mediaFileExtension,fileExt($settings['collections']['movie'].','.$settings['collections']['video']))) { ?>
                        <input type="image" name="<?=$mediaFilename;?>" onmouseover="soundButton();" class="power" onclick="soundClick(); omniRead('media_player',this.name,'false');" src="<?=$prefix[3].'play.webp';?>">
                        <input type="image" name="<?=$mediaFilename;?>" onmouseover="soundButton();" class="power" onclick="soundClick(); omniRead('text_editor',this.name,'true');" src="<?=$prefix[3].'text.webp';?>">
		    <?php } elseif (in_array($mediaFileExtension,fileExt($settings['collections']['image']))) { ?>
                        <input type="image" name="<?=$mediaFilename;?>" onmouseover="soundButton();" class="power" onclick="soundClick(); setdata('background',this.name);" src="<?=$prefix[3].'image.webp';?>">
                        <input type="image" name="<?=$mediaFilename;?>" onmouseover="soundButton();" class="power" onclick="soundClick(); omniRead('text_editor',this.name,'true');" src="<?=$prefix[3].'text.webp';?>">
                    <?php } else { ?>
                        <input type="image" name="<?=$mediaFilename;?>" onmouseover="soundButton();" class="power" onclick="soundClick(); omniPath(this.name,'','true');" src="<?=$prefix[3].'info.webp';?>">
                        <input type="image" name="<?=$mediaFilename;?>" onmouseover="soundButton();" class="power" onclick="soundClick(); omniRead('text_editor',this.name,'true');" src="<?=$prefix[3].'text.webp';?>">
                    <?php }
                } ?>
            </p>
        </td>
    </tr>
<?php } ?>
</tbody>
<tfoot>
    <tr>
        <th style="width:25%;" colspan="3"><?=term('Total elements:',$settings,$session).' '.$searchFilesCount;?></th>
        <th style="width:25%;" colspan="3"><?=$searchFilesSize;?></th>
    </tr>
</tfoot>
</table>
</div>