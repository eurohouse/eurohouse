<div class='topBarItem'>
    <p align='center' class='block'>
    <select id="wallpaperCollection" style="width:70%;text-align:<?=$session['dropdown_align'];?>;" onchange="setdata('background_buffer',this.options[this.selectedIndex].id);">
    <?php foreach ($userSubscr['background'] as $key=>$val) { ?>
    <option disabled><?=titlePkgEnt($val,'title',$settings,$session);?></option>
    <?php foreach (str_replace('./','',(glob('./'.$key.'.*.00.{png,webp}',GLOB_BRACE))) as $value) { ?>
        <option id="<?=$value;?>" <?php if ((explode('.',$value)[0]==explode('.',$session['background_buffer'])[0])&&(explode('.',$value)[1]==explode('.',$session['background_buffer'])[1])) { ?> selected="selected" <?php } ?>>
            <?=titlePkgEnt($value,'series',$settings,$session);?>
        </option>
    <?php }} ?></select>
    <input type="image" onmouseover="soundButton();" id="buttonShuffle" class="power" onclick="soundClick(); setdata('shuffle',flip(profileShuffle.value));" src="<?=$prefix[3].(($session['shuffle']!=0)?'shuffle.webp':'update.webp');?>" title="<?=term('Audio Playlist Shuffle/Repeat',$settings,$session);?>">
    <input type="image" id="buttonObserve" onmouseover="soundButton();" class="power" onclick="soundClick(); setdata('observe',flip(profileObserve.value));" src="<?=$prefix[3].'power.webp';?>" title="<?=term('Observe Background View',$settings,$session);?>">
    </p>
</div>
<div class='topBarItem'>
    <p align='center' class='block'>
    <?php if (isAuthorized()) { ?>
        <input type='text' id="omniBox" style="width:70%;" placeholder="<?=term("Type anything and press ENTER",$settings,$session);?>" value="" onkeydown="if (event.keyCode==13) { omniEnter();
        } else if (event.keyCode==27) { omniBox.value='';
        } else if (event.keyCode==8) { handleInput(this.value);
        } else if (event.keyCode==46) { handleInput(this.value);
        }" oninput="handleInput(this.value,true);">
        <input type="image" onmouseover="soundButton();" id="buttonEnter" class="power" onclick="soundClick(); omniEnter();" src="<?=$prefix[3].'return.webp';?>" title="<?=term('Execute Command',$settings,$session);?>">
        <input type="image" onmouseover="soundButton();" id="buttonBackspace" class="power" onclick="soundClick(); omniBox.value='';" src="<?=$prefix[3].'backspace.webp';?>" title="<?=term('Clear Console',$settings,$session);?>">
    <?php } else { ?>
        <input type='text' id="omniBoxAuthLogin" style="width:35%;" placeholder="<?=term('Username',$settings,$session);?>" value="" onkeydown="if (event.keyCode==13) {
            omniBoxAuthPass.value=''; omniBoxAuthPass.focus();
        } else if (event.keyCode==27) { omniBoxAuthLogin.value='';
        } else if (event.keyCode==8) { handleInput(this.value);
        } else if (event.keyCode==46) { handleInput(this.value);
        }" oninput="handleInput(this.value,true);">
        <input type='password' id="omniBoxAuthPass" style="width:35%;" placeholder="<?=term('Password',$settings,$session);?>" value="" onkeydown="if (event.keyCode==13) {
            omniAuthRequest(omniBoxAuthLogin.value,CryptoJS.SHA256(omniBoxAuthPass.value).toString(),'signin');
        } else if (event.keyCode==27) {
            omniBoxAuthPass.value=''; omniBoxAuthLogin.focus();
        } else if (event.keyCode==8) { handleInput(this.value);
        } else if (event.keyCode==46) { handleInput(this.value);
        } else if (event.keyCode==113) { seekMusic(omniBoxAuthPass.value);
        } else if (event.keyCode==115) { seekImage(omniBoxAuthPass.value);
        }" oninput="handleInput(this.value,true);">
        <input type="image" onmouseover="soundButton();" id="buttonAuthLogin" class="power" onclick="soundClick(); if (authstate()) { omniAuthRequest(); } else { omniAuthRequest(omniBoxAuthLogin.value,CryptoJS.SHA256(omniBoxAuthPass.value).toString(),'signin'); }" src="<?=$prefix[3].'user.webp';?>" title="<?=term('Sign In',$settings,$session);?>">
	<input type="image" onmouseover="soundButton();" id="buttonAuthSignup" class="power" onclick="soundClick(); if (authstate()) { omniAuthRequest(); } else { omniAuthRequest(omniBoxAuthLogin.value,CryptoJS.SHA256(omniBoxAuthPass.value).toString(),'signup'); }" src="<?=$prefix[3].'book.webp';?>" title="<?=term('Sign Up',$settings,$session);?>">
    <?php } ?>
    </p>
</div>
<div class='topBarItem'>
    <p align='center' class='block'>
    <input type="image" onmouseover="soundButton();" id="buttonAutoplay" class="power" onclick="soundClick(); setdata('autoplay',flip(profileAutoplay.value));" src="<?=$prefix[3].(($session['autoplay'])?'autopause.webp':'autoplay.webp');?>" title="<?=term('Enable Autoplay',$settings,$session);?>">
    <input type='button' id="currentTime" style="width:62%;" onclick="soundClick(); setdata('timedisp',flip(profileTimedisp.value));" value="<?=($session['timedisp']!=0)?chooseCalendar(time(),$session,$settings):timedate(time(),$session,$settings);?>">
    <input type="image" id="buttonRewind" onmouseover="soundButton();" class="power" onclick="soundClick(); omniPlaylist(-2);" src="<?=$prefix[3].'rew.webp';?>" title="<?=term('Previous Track',$settings,$session);?>">
    <input type="image" id="buttonFastForward" onmouseover="soundButton();" class="power" onclick="soundClick(); omniPlaylist(-1);" src="<?=$prefix[3].'ff.webp';?>" title="<?=term('Next Track',$settings,$session);?>">
    </p>
</div>
<div class='topBarItem'>
    <p align='center' class='block'>
    <input type="image" onmouseover="soundButton();" id="buttonSlideshow" class="power" onclick="soundClick(); if (profileBackground.value!='') { setdata('background',''); } else { setdata('slideshow',nextImage('0;5',profileSlideshow.value)); }" src="<?=$prefix[3].(($session['background']!='')?'image.webp':(($session['slideshow'])?'speed.webp':'time.webp'));?>" title="<?=term('Toggle Slideshow/Dynamic Wallpaper',$settings,$session);?>">
    <input type='button' id="alarmTime" style="width:36%;" onclick="soundClick(); setdata('memo',''); pauseAudio(alarmPlayer);" value="00:00">
    <input id="showUserAvatarBadgeTop" type='image' onmouseover="soundButton();" class="power" src="<?=$prefix[0].$session['avatar'].'.webp';?>" title="<?=term('User Avatar',$settings,$session);?>" onclick="soundClick(); setdata('face',flip(profileFace.value));">
    <select id="setUnits" style="width:16%;" onchange="setdata('units',setUnits.options[setUnits.selectedIndex].id);">
    <?php foreach (explode(',',$session['units_list']) as $selID) { ?>
        <option id="<?=$selID;?>" <?php if ($session['units']==$selID) { ?> selected <?php } ?>><?=$selID;?></option>
    <?php } ?>
    </select>
    <input type="image" id="buttonPlay" onmouseover="soundButton();" class="power" onclick="soundClick(); if (profilePlaying.value!=0) { omniPause(); } else { omniListen(EE2EE.decode(profileMelody.value,profileSessionID.value,profileNumeric.value,profileSeparator.value),false,profileCurrent.value); } setdata('playing',flip(profilePlaying.value));" src="<?=$prefix[3].(($session['playing']!=0)?'pause.webp':(($session['play_backwards']!=0)?'playback.webp':'play.webp'));?>" title="<?=term('Audio Play/Pause',$settings,$session);?>">
    <input type="image" onmouseover="soundButton();" id="buttonSpectate" class="power" onclick="soundClick(); setdata('spectate',flip(profileSpectate.value));" src="<?=$prefix[3].'unpower.webp';?>" title="<?=term('Spectate Mode',$settings,$session);?>">
    </p>
</div>
<div class='topBarItem'>
    <p align='center' class='block'>
    <input type="image" onmouseover="soundButton();" id="buttonAuthState" class="power" onclick="soundClick(); if (authstate()) { omniAuthRequest(); } else { omniAuthRequest(omniBoxAuthLogin.value,CryptoJS.SHA256(omniBoxAuthPass.value).toString(),'signout'); }" src="<?=$prefix[3].((isAuthorized())?'user.webp':'anonym.webp');?>" title="<?=term('Sign Out',$settings,$session);?>">
    <input type='button' id="usernameBanner" style="width:43%;" onclick="soundClick(); clip(this.value);" value="<?=$sessionID;?>">
    <input type="image" onmouseover="soundButton();" id="buttonRequestLock" class="power" onclick="soundClick(); invertLockRequest();" src="<?=$prefix[3].(($request['lock']!='false')?'lock.webp':'key.webp');?>" title="<?=term('Expand/Collapse Enhanced View',$settings,$session);?>">
    <input type="image" onmouseover="soundButton();" id="buttonMenu" class="power" onclick="soundClick(); setdata('menu_view',nextImage('thumb;menu;list',profileMenuView.value)); window.location.reload();" src="<?php if (($session['menu_view']=='thumb')||($session['menu_view']=='thumbnail')||($session['menu_view']=='thumbs')||($session['menu_view']=='thumbnails')) {
    echo $prefix[3].'thumb.webp';
} elseif (($session['menu_view']=='icon')||($session['menu_view']=='icons')||($session['menu_view']=='menu')||($session['menu_view']=='grid')) {
    echo $prefix[3].'menu.webp';
} else {
    echo $prefix[3].'list.webp';
} ?>" title="<?=term('Menu View Mode',$settings,$session);?>">
    <input type="image" onmouseover="soundButton();" id="buttonUpdate" class="power" onclick="soundClick(); getPkgSequence('get -i '+document.getElementById('updateChannel'+CryptoJS.MD5('backward').toString()).value,'get ',0);" src="<?=$prefix[3].'world.webp';?>" title="<?=term('Eurohouse Update',$settings,$session);?>">
    <input type="image" onmouseover="soundButton();" id="buttonEscape" class="power" onclick="soundClick(); omniBack(profileParent.value);" src="<?=$prefix[3].((file_exists('mode.'.$request['mode'].'.php'))?'escape.webp':'forward.webp');?>" title="<?=term('Go Back/Go Forward',$settings,$session);?>">
    </p>
</div>
