<?php include 'backend.php'; ?>
<html>
<head>
    <meta name="viewport" content="<?=$viewportParam;?>">
    <meta charset="UTF-8">
    <?php
    $curModeFile=(file_exists('mode.'.$request['mode'].'.php'))?selectedLines('mode.'.$request['mode'].'.php',[1]):selectedLines('welcome_screen.php',[1]);
    $curModeLangPack=annotationString($curModeFile[1]);
    $curModeLangArr=valarr($curModeLangPack,'; ',': ');
    $curModeLangName=(isset($curModeLangArr[$session['units']]))?$curModeLangArr[$session['units']]:snakeToSpaces((file_exists('mode.'.$request['mode'].'.php'))?$request['mode']:'welcome_screen');
    ?>
    <title><?=$curModeLangName.' · '.$session['title'].' (@'.$sessionID.') · '.titlePkgEnt('eurohouse','title',$settings,$session);?></title>
    <meta name="description" content="<?=titlePkgEnt('eurohouse','description',$settings,$session);?>">
    <link rel="shortcut icon" href="<?=$prefix[3].'.'.$session['avatar'].'.webp';?>" type="image/x-icon">
    <?php if (file_exists('mode.'.$request['mode'].'.php')) {
            $isModeNull=0; $curModeFile=selectedLines('mode.'.$request['mode'].'.php',[2,3]);
            if (strpos($curModeFile[2],'-->')!==false) {
                $curMode1=str_replace(' -->','',str_replace('<!-- ','',$curModeFile[2]));
                $parent=($curMode1=='<ref>')?$request['ref']:$curMode1;
            } else { $parent='main_menu'; }
            $isRef=(strpos($curModeFile[3],'-->')!==false)?str_replace(' -->','',str_replace('<!-- ','',$curModeFile[3])):'false';
        } else { $isModeNull=1; $parent='main_menu'; $isRef='false'; }
    include 'dynamic_styles.php';
    foreach ($settings['libraries']['domestic'] as $key=>$val) { ?>
        <script src="<?=$key;?>" <?=$val;?>></script>
    <?php }
    foreach ($settings['libraries']['foreign'] as $key=>$val) { ?>
        <script src="<?=$key;?>" <?=$val;?>></script>
    <?php }
    include 'frontend.php'; include 'startup.php'; ?>
</head>
<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-QPPGNT8232"></script>
<script>
    window.dataLayer=(window.dataLayer||[]);
    function gtag() { dataLayer.push(arguments); }
    gtag('js',new Date()); gtag('config','G-QPPGNT8232');
</script>
<body>
    <div class='overlay'>
        <?php foreach ($request as $key=>$value) { ?>
            <input type='hidden' id="<?='request'.ucfirst($key);?>" value="<?=$value;?>">
        <?php }
        foreach ($postRequest as $key=>$value) { ?>
            <input type='hidden' id="<?='postRequest'.snakeToCamel($key);?>" value="<?=$value;?>">
        <?php }
	foreach ($settings['defaults']['profile'] as $key=>$value) { ?>
            <input type='hidden' id="<?='profileSetup'.snakeToCamel($key);?>" value="<?=$value;?>">
        <?php }
	foreach ($settings['defaults']['subscription'] as $key=>$value) { ?>
            <input type='hidden' id="<?='profileSetupSubscr'.snakeToCamel($key);?>" value="<?=$value;?>">
        <?php }
        foreach ($session as $key=>$value) { ?>
            <input type='hidden' id="<?='profile'.snakeToCamel($key);?>" value="<?=$value;?>">
        <?php }
        foreach ($subscr as $key=>$value) { ?>
            <input type='hidden' id="<?='profileSubscription'.snakeToCamel($key);?>" value="<?=$value;?>">
        <?php }
        foreach ($updateChannel as $key=>$value) { ?>
            <input type='hidden' id='<?='updateChannel'.md5($key);?>' value="<?=$value;?>">
        <?php }
        foreach ($downloadChannel as $key=>$value) { ?>
            <input type='hidden' id='<?='downloadChannel'.md5($key);?>' value="<?=$value;?>">
        <?php } ?>
        <input type='hidden' id='profilePangram' value="<?=$session['pangram_'.(($settings['localization']['pangram'][$session['units']])?$settings['localization']['pangram'][$session['units']]:$settings['localization']['pangram']['default'])];?>">
        <input type='hidden' id='profileLocalizedPageName' value="<?=$curModeLangName;?>">
	<input type='hidden' id='profileCurrentIPSocket' value="<?=getCurrentWebAddr('socket','socket');?>">
        <input type='hidden' id='profileEffects' value="">
        <input type='hidden' id='profileBackload' value="<?=$backloadString;?>">
        <input type='hidden' id='profilePrefData' value="<?=valstr($prefix,';',':');?>">
        <input type='hidden' id='profileAvaPrefix' value="<?=$prefix[1];?>">
        <input type='hidden' id='profilePrefix' value="<?=$prefix[3];?>">
        <input type='hidden' id='profileNullUserName' value="<?=$nulluser;?>">
        <input type='hidden' id='profileSuperUserName' value="<?=$superuser;?>">
        <input type='hidden' id="profileContentData" value="">
        <input type='hidden' id="profileMyVisitorsData" value="<?=json_encode($visitors,JSON_UNESCAPED_UNICODE);?>">
        <input type='hidden' id="profileSubscriptions" value="<?=json_encode($userSubscr,JSON_UNESCAPED_UNICODE);?>">
        <input type='hidden' id="profileIsSession" value="<?=isAuthorized();?>">
        <input type='hidden' id="profileSessionID" value="<?=$sessionID;?>">
        <input type='hidden' id="profilePostBackEff" value="0">
        <input type='hidden' id="profilePostTickEff" value="0">
        <input type='hidden' id="profileUsersList" value="<?=implode(',',$usersList)?>">
	<input type='hidden' id="profileUserAIData" value="<?=(isAuthorized())?json_encode($userAIData,JSON_UNESCAPED_UNICODE):'[]';?>">
	<input type='hidden' id="profilePostUserAIData" value="<?=(isAuthorized())?json_encode($userAIData,JSON_UNESCAPED_UNICODE):'[]';?>">
	<input type='hidden' id="profileUserAICurNum" value="<?=(isAuthorized())?max(array_keys($userAIData)):0;?>">
	<input type='hidden' id="profileUserAIMaxNum" value="<?=(isAuthorized())?max(array_keys($userAIData)):0;?>">
	<input type='hidden' id="profileUserEmbedData" value="<?=(isAuthorized())?json_encode($userEmbedData,JSON_UNESCAPED_UNICODE):'[]';?>">
	<input type='hidden' id="profilePostUserEmbedData" value="<?=(isAuthorized())?json_encode($userEmbedData,JSON_UNESCAPED_UNICODE):'[]';?>">
	<input type='hidden' id="profileUserEmbedCurNum" value="<?=(isAuthorized())?max(array_keys($userEmbedData)):0;?>">
	<input type='hidden' id="profileUserEmbedMaxNum" value="<?=(isAuthorized())?max(array_keys($userEmbedData)):0;?>">
        <input type='hidden' id="profileMetaData" value="<?=json_encode($metadata,JSON_UNESCAPED_UNICODE);?>">
	<input type='hidden' id="profileMetaList" value="<?=implode(' | ',array_keys($metadata));?>">
        <input type='hidden' id="profileMsgCounter" value="0">
        <input type='hidden' id="profileMsgMaxCount" value="0">
        <input type='hidden' id="profileMsgCurrent" value="">
        <input type='hidden' id="profileCodexBox" value="<?=implode(';',(str_replace('./','',(glob('./*.macros.txt')))));?>">
        <input type='hidden' id="profileSpeechBox" value="<?=implode(';',(str_replace('./','',(glob('./*.dialogue.txt')))));?>">
        <input type='hidden' id="profileMessengerJSONs" value="">
        <input type='hidden' id="profileMyMessengerData" value="<?=(isAuthorized())?json_encode($userMsgData,JSON_UNESCAPED_UNICODE):'[]';?>">
        <input type='hidden' id="profilePostMyMessengerData" value="<?=(isAuthorized())?json_encode($userMsgData,JSON_UNESCAPED_UNICODE):'[]';?>">
        <input type='hidden' id='profileAvatarIcons' value="<?=implode(';',(str_replace('./','',(glob('./'.$prefix[0].'*.webp')))));?>">
        <form id="upload" method="POST" style="display:none;">
            <input type="file" name="file" id="filebrowser" onchange='uploadFile();'>
        </form>
        <p align='center' class='block'>
            <input type="image" onmouseover="soundButton();" class="power" style="display:none;" id="powerButton" onclick="soundClick(); setdata('observe',flip(profileObserve.value));" src="<?=$prefix[3].'power.webp';?>">
        </p>
        <div class='topbar'>
        <input type='hidden' id='profileParent' value="<?=$parent;?>">
        <input type='hidden' id='profileIsRef' value="<?=$isRef;?>">
        <input type='hidden' id='profileIsModeNull' value="<?=$isModeNull;?>">
        <?php include 'dashboard.php'; ?>
        </div>
        <div class='upperGap'>
            <span id='showUsUrgent' class="urgent" onclick="soundClick(true); (profileMorse.value!=0)?((sequentialPlayer.isPlaying!=false)?sequentialPlayer.stop():sequentialPlayer.playFullSequence(this.innerText)):clip(this.innerText);"></span>
            <audio id="audioPlayer" style="width:80%;position:relative;" preservesPitch="<?=boolval($session['preserves_pitch']);?>" volume="<?=$session['audio_volume'];?>" playbackRate="<?=$session['audio_speed'];?>" onended="if (profileAutoplay.value!=0) { omniPlaylist(profileShuffle.value); }" ontimeupdate="savePlayState();" onpause="setdata('playing',0); $('#buttonPlay').attr('src',profilePrefix.value+((profilePlayBackwards.value!=0)?'playback.webp':'play.webp'));" onplay="setdata('playing',1); $('#buttonPlay').attr('src',profilePrefix.value+'pause.webp');" onvolumechange="setdata('audio_volume',this.volume);" onratechange="setdata('audio_speed',this.playbackRate);" onloadedmetadata="setdata('duration',this.duration);">
        </div>
        <div class='panel'>
            <?php include (file_exists('mode.'.$request['mode'].'.php'))?'mode.'.$request['mode'].'.php':'welcome_screen.php'; ?>
        </div>
        <div class='lowerGap'>
            <span class="marquee" id='showUsText' onclick="soundClick(true); clip(this.innerText);"></span>
        </div>
        <audio id="backgroundPlayer" src="<?=$session['background_sound'];?>" onended="playAudio(this,this.src);">
        <audio id="tickerPlayer" src="<?=$session['ticking_sound'];?>" onended="playAudio(this,this.src);">
        <audio id="alarmPlayer" src="<?=$session['alarm_sound'];?>">
        <audio id="soundPlayer"><audio id="typePlayer">
        <audio id="errorPlayer"><audio id="notifyPlayer">
    </div>
</body>
</html>
