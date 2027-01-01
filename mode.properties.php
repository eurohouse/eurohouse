<!-- info -->
<!-- AD: Propiedades; AG: Propiedades; AR: Propiedades; AT: Objekteigenschaften; BE: Propriétés; BR: Propriedades; CH: Notitias Objectum; CL: Propiedades; CN: 文件信息和属性; CO: Propiedades; CU: Propiedades; CY: Ταξινόμηση; DD: Objekteigenschaften; DE: Objekteigenschaften; DR: Objekteigenschaften; ES: Propiedades; FR: Propriétés; GR: Ταξινόμηση; HE: Objekteigenschaften; IN: वस्तु गुण; IT: Proprietà; JP: ファイル情報; KP: 파일정보; KR: 파일정보; LK: वस्तुगुणाः; MC: Propriétés; MD: Proprietățile; MX: Propiedades; NP: དངོས་པོའི་ཁྱད་ཆོས།; PT: Propriedades; RO: Proprietățile; RS: Својства објекта; RU: Свойства; SM: Proprietà; SP: Notitias Objectum; TR: Nesne özellikleri; UA: Властивості об'єкту; VA: Notitias Objectum -->
<!-- <ref> -->
<!-- true -->
<?php
if ($request['lock']!='false') {
    if (!str_starts_with(basename($request['input']),'.')) {
        if ((path_root($request['input']))||($request['input']=='')) {
            $objFile=[
                'free_disk_space'=>sizestr(disk_free_space('/'),$settings['localization']['size'],$session['units']),
                'server_addr'=>getCurrentWebAddr('server'),
                'remote_addr'=>getCurrentWebAddr(),
                'server_sock'=>getCurrentWebAddr('server','socket'),
                'remote_sock'=>getCurrentWebAddr('client','socket'),
                'uname'=>[
                    'a'=>php_uname('a'),'m'=>php_uname('m'),
                    'n'=>php_uname('n'),'r'=>php_uname('r'),
                    's'=>php_uname('s'),'v'=>php_uname('v'),
                ]
            ];
        } elseif ((is_dir($request['input']))&&(!is_link($request['input']))) {
            $objFile=[
                'name'=>$request['input'],
                'type'=>filetype($request['input']),
                'size'=>dir_size($request['input']),
                'mode'=>substr(sprintf('%o',fileperms($request['input'])),-4)
            ];
        } else {
            $objFile=[
                'name'=>$request['input'],
                'type'=>filetype($request['input']),
                'size'=>filesize($request['input']),
                'mode'=>substr(sprintf('%o',fileperms($request['input'])),-4)
            ];
        }
    }
} else {
    if (!str_starts_with(basename($request['input']),'.')) {
        $objFile=fileopen($request['input']);
    }
} if ($request['args']!='') {
    if (strpos($request['args'],'/')!==false) {
        $objReadyArgs=explode('/',$request['args']);
        $objReadyTab=$objFile; $objReadyScope=$objFile;
        foreach ($objReadyArgs as $objReadyArg) {
            $objReadyScope=$objReadyTab[$objReadyArg];
            $objReadyTab=$objReadyScope;
        } $objReadyData=$objReadyScope;
    } else {
        $objReadyScope=$objFile[$request['args']];
        $objReadyData=$objReadyScope;
    }
} else {
    $objReadyData=$objFile;
} if (is_array($objReadyData)) { ?>
    <p align='center' class='block'>
        <input class="text" id="objDataFile" style="width:30%;" type="text" placeholder="<?=term('Name',$settings,$session);?>" value="<?=$request['input'];?>" onkeydown="if (event.keyCode==13) { omniPath(objDataFile.value,objDataPath.value,'false');
        } else if (event.keyCode==27) { this.value='';
        } else if (event.keyCode==8) { handleInput(this.value);
        } else if (event.keyCode==46) { handleInput(this.value);
        }" oninput="handleInput(this.value,true);">
        <input class="text" id="objDataPath" style="width:30%;" type="text" placeholder="<?=term('Path',$settings,$session);?>" value="<?=$request['args'];?>" onkeydown="if (event.keyCode==13) { omniPath(objDataFile.value,objDataPath.value,'false');
        } else if (event.keyCode==27) { this.value='';
        } else if (event.keyCode==8) { handleInput(this.value);
        } else if (event.keyCode==46) { handleInput(this.value);
        }" oninput="handleInput(this.value,true);">
        <input type="image" onmouseover="soundButton();" class="power" id="buttonOpen" onclick="soundClick(); omniPath(objDataFile.value,objDataPath.value,'false');" src="<?=$prefix[3].'open.webp';?>">
        <input type="image" onmouseover="soundButton();" class="power" id="buttonSave" onclick="soundClick(); data(objDataFile.value,'add',objDataPath.value,objDataValue.value,((superuser())?'rw':profileSessionID.value),'r');" src="<?=$prefix[3].'save.webp';?>">
	 <input type="image" onmouseover="soundButton();" class="power" id="buttonTrash" onclick="soundClick(); recycleBin.move(objDataFile.value); window.location.reload();" src="<?=$prefix[3].'trash.webp';?>"><br>
        <input class="text" id="objDataValue" style="width:60%;" type="text" placeholder="<?=term('Value',$settings,$session);?>" value="" onkeydown="if (event.keyCode==13) {
            data(objDataFile.value,'add',objDataPath.value,objDataValue.value,((superuser())?'rw':profileSessionID.value),'r');
        } else if (event.keyCode==27) { this.value='';
        } else if (event.keyCode==8) { handleInput(this.value);
        } else if (event.keyCode==46) { handleInput(this.value);
        }" oninput="handleInput(this.value,true);">
        <input type="image" onmouseover="soundButton();" class="power" id="buttonAdd" onclick="soundClick(); data(objDataFile.value,'pack',objDataPath.value,objDataValue.value,((superuser())?'rw':profileSessionID.value),'r');" src="<?=$prefix[3].'plus.webp';?>">
        <input type="image" onmouseover="soundButton();" class="power" id="buttonRemove" onclick="soundClick(); data(objDataFile.value,'unpack',objDataPath.value,objDataValue.value,((superuser())?'rw':profileSessionID.value),'r');" src="<?=$prefix[3].'min.webp';?>">
        <input type="image" onmouseover="soundButton();" class="power" id="buttonDelete" onclick="soundClick(); del(objDataFile.value,((superuser())?'rw':profileSessionID.value),'r'); window.location.reload();" src="<?=$prefix[3].'error.webp';?>">
    </p><?php
    foreach ($objReadyData as $key=>$value) {
        $goArg=($request['args']!='')?$request['args'].'/'.$key:$key;
    ?><p align='center'>
    <input type="button" name="<?=$goArg;?>" value="<?=$key;?>" style="width:30%;" onmouseover="soundButton();" onclick="soundClick(); omniPath(requestInput.value,this.name,requestLock.value);">
    <input type="button" name="<?=$goArg;?>" value="<?=$value;?>" style="width:50%;" onmouseover="soundButton();" onclick="soundClick(); omniPath(requestInput.value,this.name,requestLock.value);">
    <?php if ($request['lock']=='false') { ?>
    <input type="image" name="<?=$goArg;?>" onmouseover="soundButton();" class="power" onclick="soundClick(); data(objDataFile.value,'drop',this.name,objDataValue.value,((superuser())?'rw':profileSessionID.value),'r');" src="<?=$prefix[3].'trash.webp';?>">
    <?php } ?>
</p><?php }
} else { ?>
<p align='center'><?=$objReadyData;?></p>
<?php } ?>