<!-- help -->
<!-- BE: Intelligence artificielle; CH: Intellegentia Artificialis; CN: 人工智能; CY: Τεχνητή Νοημοσύνη; FR: Intelligence artificielle; GR: Τεχνητή Νοημοσύνη; IN: कृत्रिम होशियारी; IT: Intelligenza artificiale; JP: 人工知能; KP: 인공지능; KR: 인공지능; LK: कृत्रिम बुद्धि; MC: Intelligence artificielle; NP: མིས་བཟོས་རིག་སྟོབས།; RS: Вештачка интелигенција; RU: Искусственный интеллект; SM: Intelligenza artificiale; SP: Intellegentia Artificialis; UA: Штучний інтелект; VA: Intellegentia Artificialis -->
<?php if (!file_exists($sessionID.'_files/artificial_intelligence.json')) {
    file_put_contents($sessionID.'_files/artificial_intelligence.json','[]');
} if (!file_exists($sessionID.'_files/embeddings.json')) {
    file_put_contents($sessionID.'_files/embeddings.json','[]');
} ?>
<div class='customPanel' style="width:100%;height:5.6em;left:0px;top:0px;">
    <p align='center' class='block'>
        <input id="buttonSwitchBase64" type='image' onmouseover="soundButton();" class="power" src="<?=$prefix[3].(($session['base64']!=0)?'key.webp':'lock.webp');?>" title="<?=term('Switch Base64 Data Inputs',$settings,$session);?>" onclick="soundClick(true); setdata('base64',flip(profileBase64.value));">
	<input type="text" id="setAIModel" style="width:67%;" value="<?=$session['model'];?>" placeholder="<?=term('AI Model',$settings,$session);?>" onkeydown="
        if (event.keyCode==13) {
            setdata('model',this.value); if (/embed|rerank|decision|moderation/.test
(profileEndpoint.value)) {
		setdata('redirect_'+(profileEndpoint.value)
.trim().replaceAll('/','_'),this.value);
	    } else if (/model/.test(profileEndpoint.value)) {
	    } else {
		setdata('redirect_chat',this.value);
	    }
        } else if (event.keyCode==27) {
            this.value=''; setdata('model',this.value);
        } else if (event.keyCode==8) {
            handleInput(this.value);
        } else if (event.keyCode==46) {
            handleInput(this.value);
        }" oninput="handleInput(this.value,true);">
	<input type="image" class="power" id="buttonParamEnter" onmouseover="soundButton();" src="<?=$prefix[3].'return.webp';?>" onclick="soundClick();
setdata('model',setAIModel.value);
if (/embed|rerank|decision|moderation/.test(profileEndpoint.value)) {
    setdata('redirect_'+(profileEndpoint.value)
.trim().replaceAll('/','_'),setAIModel.value);
} else if (/model/.test(profileEndpoint.value)) {
} else {
    setdata('redirect_chat',setAIModel.value);
}">
	<input type="image" class="power" id="buttonParamBackspace" onmouseover="soundButton();" src="<?=$prefix[3].'backspace.webp';?>" onclick="soundClick(); setAIModel.value=''; setdata('model',setAIModel.value);"><br>
	<input id="buttonSwitchContext" type='image' onmouseover="soundButton();" class="power" src="<?=$prefix[3].(($session['context']!=0)?'menu.webp':'list.webp');?>" title="<?=term('Switch Data Input Context',$settings,$session);?>" onclick="soundClick(true); setdata('context',flip(profileContext.value));">
	<select id="endpointVersionPicker" style="width:13%;" onchange="setdata('endpoint_version',endpointVersionPicker.options[endpointVersionPicker.selectedIndex].id);">
        <?php foreach ($settings['endpoints']['versions'] as $val) { ?>
            <option id="<?=$val;?>" <?php if ($session['endpoint_version']==$val) { ?> selected <?php } ?>><?=$val;?></option><?php } ?>
        </select>
        <select id="endpointPicker" style="width:<?=(isAuthorized())?43:70;?>%;" onchange="setdata('endpoint',endpointPicker.options[endpointPicker.selectedIndex].id);
if (/model/.test(profileEndpoint.value)) {
} else if (/embed|rerank|decision|moderation/.test(profileEndpoint.value)) {
    setAIModel.value=document.getElementById('profileRedirect'+
snakeToCamel((profileEndpoint.value).trim().replaceAll('/','_'))).value;
    setdata('model',document.getElementById('profileRedirect'+
snakeToCamel((profileEndpoint.value).trim().replaceAll('/','_'))).value);
} else {
    setAIModel.value=profileRedirectChat.value;
    setdata('model',profileRedirectChat.value);
}">
        <?php foreach ($settings['endpoints']['functions'] as $val) { ?>
            <option id="<?=$val;?>" <?php if ($session['endpoint']==$val) { ?> selected <?php } ?>><?=$val;?></option><?php } ?>
        </select>
    <?php if (isAuthorized()) { ?>
    <input type="image" class="power" id="buttonPrev" onmouseover="soundButton();" src="<?=$prefix[3].'prev.webp';?>" onclick="soundClick(); var cur=0; var max=0;
if (/model|embed|rerank|decision|moderation/.test(profileEndpoint.value)) {
    cur=parseInt(profileUserEmbedCurNum.value);
    max=parseInt(profileUserEmbedMaxNum.value);
    cur=(cur<=0)?max:(cur-1); profileUserEmbedCurNum.value=cur;
    markdown_disp.innerHTML=unescapeHtml(marked
.parse(getAIRecordContent(profileUserEmbedCurNum.value,profileEndpoint.value)));
} else {
    cur=parseInt(profileUserAICurNum.value);
    max=parseInt(profileUserAIMaxNum.value);
    cur=(cur<=0)?max:(cur-1); profileUserAICurNum.value=cur;
    markdown_disp.innerHTML=unescapeHtml(marked
.parse(getAIRecordContent(profileUserAICurNum.value,profileEndpoint.value)));
}">
    <input type="image" class="power" id="buttonNext" onmouseover="soundButton();" src="<?=$prefix[3].'next.webp';?>" onclick="soundClick(); var cur=0; var max=0;
if (/model|embed|rerank|decision|moderation/.test(profileEndpoint.value)) {
    cur=parseInt(profileUserEmbedCurNum.value);
    max=parseInt(profileUserEmbedMaxNum.value);
    cur=(cur>=max)?0:(cur+1); profileUserEmbedCurNum.value=cur;
    markdown_disp.innerHTML=unescapeHtml(marked
.parse(getAIRecordContent(profileUserEmbedCurNum.value,profileEndpoint.value)));
} else {
    cur=parseInt(profileUserAICurNum.value);
    max=parseInt(profileUserAIMaxNum.value);
    cur=(cur>=max)?0:(cur+1); profileUserAICurNum.value=cur;
    markdown_disp.innerHTML=unescapeHtml(marked
.parse(getAIRecordContent(profileUserAICurNum.value,profileEndpoint.value)));
}">
    <input type="image" class="power" id="buttonTrash" onmouseover="soundButton();" src="<?=$prefix[3].'trash.webp';?>" onclick="soundClick(); promptGPT.value=''; markdown_disp.innerHTML=''; if (authstate()) {
    if (/model|embed|rerank|decision|moderation/.test(profileEndpoint.value)) {
        set(profileSessionID.value+'_files/embeddings.json','[]','rw');
	profileUserEmbedCurNum.value=0;
    } else {
	set(profileSessionID.value+'_files/artificial_intelligence.json','[]','rw');
	profileUserAICurNum.value=0;
    }
}">
    <?php } ?><br>
    <input id="buttonAIFileForm" type='image' onmouseover="soundButton();" class="power" src="<?=$prefix[3].'open.webp';?>" title="<?=term('Upload File For AI',$settings,$session);?>" onclick="soundClick(); pickContextFiles();">
    <input type="text" id="promptGPT" style="width:67%;" placeholder="<?=term("Ask artificial intelligence anything",$settings,$session);?>" value="" onkeydown="if (event.keyCode==13) {
        AI((this.value).trim()).then(reply=>{
            if (notNull(reply)) {
                markdown_disp.innerHTML=marked.parse(reply);
		if (authstate()) {
		    if (/model|embed|rerank|decision|moderation/.test
(profileEndpoint.value)) {
		    	profileUserAIMaxNum.value=Math
			.max(...Object.keys(jsonarr(profileUserAIData.value))
			.map(Number));
		    	profileUserAICurNum.value=parseInt(profileUserAIMaxNum.value);
		    } else {
			profileUserEmbedMaxNum.value=Math
			.max(...Object.keys(jsonarr(profileUserEmbedData.value))
			.map(Number));
		    	profileUserEmbedCurNum.value=parseInt(profileUserEmbedMaxNum.value);
		    }
		}
            }
        }).catch(error=>{ console.error(error); });
    } else if (event.keyCode==27) {
	this.value=''; markdown_disp.innerHTML='';
    } else if (event.keyCode==8) { handleInput(this.value);
    } else if (event.keyCode==46) { handleInput(this.value);
    }" oninput="handleInput(this.value,true);">
    <input type="image" class="power" id="buttonFormKeyboard" onmouseover="soundButton();" src="<?=$prefix[3].'keyboard.webp';?>" onclick="soundClick(); AI((promptGPT.value).trim()).then(reply=>{
    if (notNull(reply)) {
            markdown_disp.innerHTML=marked.parse(reply);
	    if (authstate()) {
		if (/model|embed|rerank|decision|moderation/.test
(profileEndpoint.value)) {
		    profileUserEmbedMaxNum.value=Math
		    .max(...Object.keys(jsonarr(profileUserEmbedData.value))
		    .map(Number));
	            profileUserEmbedCurNum.value=parseInt(profileUserEmbedMaxNum.value);
		} else {
		    profileUserAIMaxNum.value=Math
		    .max(...Object.keys(jsonarr(profileUserAIData.value))
		    .map(Number));
	            profileUserAICurNum.value=parseInt(profileUserAIMaxNum.value);
		}
	    }
        }
    }).catch(error=>{ console.error(error); });">
    <input type="image" class="power" id="buttonFormBackspace" onmouseover="soundButton();" src="<?=$prefix[3].'backspace.webp';?>" onclick="soundClick(); promptGPT.value=''; markdown_disp.innerHTML='';"></p>
</div>
<div id='markdown_disp' class='customPanel' style="width:100%;height:60%;left:0px;top:0px;overflow-y:scroll;">
</div>
