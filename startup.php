<script>
window.onload=function() {
    if (window.history.replaceState) {
        window.history.replaceState(null,null,window.location.href);
    } if ((profileAutoplay.value==1)&&(profilePlaying.value==1)) {
        omniListen(EE2EE.decode(profileMelody.value,profileSessionID.value,profileNumeric.value,profileSeparator.value));
    } if (requestMode.value=='media_player') {
        replayVideo(video);
    } else if (requestMode.value=='volume_control') {
        audioVolInd.value=superRound(100*profileAudioVolume.value)+'%';
        audioRatInd.value=superRound(100*profileAudioSpeed.value)+'%';
        videoVolInd.value=superRound(100*profileVideoVolume.value)+'%';
        videoRatInd.value=superRound(100*profileVideoSpeed.value)+'%';
    } else if (requestMode.value=='text_editor') {
	if (authstate()) { countText(); }
    } else if (requestMode.value=='sticky_notes') {
	if (authstate()) { countNote(); }
    } else if (requestMode.value=='album_tracklist') {
        playlistCollectionHTML();
    } else if (requestMode.value=='statistics') {
        populateIpStats(profileCurrentIPSocket.value);
    }
};
$(document).ready(function() {
    <?php foreach ($settings['runtime']['intervals'] as $key=>$val) { ?>
        setInterval(<?=$key;?>,<?=$val;?>);
    <?php } ?>
});
function subscriptions() {
    $.ajax({
        url: 'subscriptions.php',
        success: function(data) {
            $('#profilePrefData').val(pager(data,0));
            profileAvaPrefix.value=(profilePrefData.value).split(',')[1];
            profilePrefix.value=(profilePrefData.value).split(',')[3];
            $('#profileSubscriptions').val(pager(data,1));
            $('#profileMyVisitorsData').val(pager(data,2));
	    $('#profileUserAIData').val((authstate())?pager(data,3):[]);
	    if (profileUserAIData.value!=profilePostUserAIData.value) {
                if ((authstate())&&(requestMode.value=='artidicial_intelligence')) {
		    playAudio(notifyPlayer,profileNotifySound.value);
		}
            } profilePostUserAIData.value=profileUserAIData.value;
	    $('#profileUserAIMaxNum').val((authstate())?Math.max(...Object.keys(jsonarr(profileUserAIData.value)).map(Number)):0);
	    $('#profileUserEmbedData').val((authstate())?pager(data,4):[]);
	    if (profileUserEmbedData.value!=profilePostUserEmbedData.value) {
                if ((authstate())&&(requestMode.value=='artidicial_intelligence')) {
		    playAudio(notifyPlayer,profileNotifySound.value);
		}
            } profilePostUserEmbedData.value=profileUserEmbedData.value;
	    $('#profileUserEmbedMaxNum').val((authstate())?Math.max(...Object.keys(jsonarr(profileUserEmbedData.value)).map(Number)):0);
	}
    });
}
function repository() {
    $.ajax({
        url: 'repository.php',
        success: function(data) {
            $('#profileContentData').val(pager(data,0));
        }
    });
}
function messenger() {
    $.ajax({
        url: 'messenger.php',
        success: function(data) {
            $('#profileMessengerJSONs').val(pager(data,0));
            profileMyMessengerData.value=openJournal(profileSessionID.value,profileMessengerJSONs);
            if (profileMyMessengerData.value!=profilePostMyMessengerData.value) {
                if (authstate()) { playAudio(notifyPlayer,profileNotifySound.value); }
            } profilePostMyMessengerData.value=profileMyMessengerData.value;
        }
    });
}
function sticky_notes() {
    $.ajax({
        url: 'sticky_notes.php',
        success: function(data) {
            $('#profileMetaData').val(pager(data,0));
            $('#profileMetaList').val(Object.keys(jsonarr(profileMetaData.value)).join(' | '));
        }
    });
}
function world_clock() {
    $.ajax({
        url: 'world_clock.php',
        success: function(data) {
            $('#currentTime').val(pager(data,profileTimedisp.value));
            $('#alarmTime').val((pager(data,2)!='00:00')?pager(data,2):((profilePlayBackwards.value!=0)?hhmmss((profileDuration.value-profileCurrent.value),true):hhmmss(profileCurrent.value,true)));
            if ((pager(data,2)!='00:00')&&(pager(data,2)!='--:--')&&(profileMemo.value!='')) {
                playAudio(tickerPlayer,profileTickingSound.value);
            } else { pauseAudio(tickerPlayer); }
            if ((pager(data,2)=='--:--')&&(profileMemo.value!='')) {
                playAudio(alarmPlayer,profileAlarmSound.value);
                setdata('memo','');
            } $('#profileEffects').val(pager(data,4));
            $('#profilePangram').val(pager(data,5));
            $('#usernameBanner').val(profileSessionID.value); if (authstate()) {
		const filteredMessages=filterMessages(profileMyMessengerData.value);
		const messageKeys=Object.keys(filteredMessages);
		const messageValues=Object.values(filteredMessages);
		const maxIndex=messageKeys.length>0?messageKeys.length-1:-1;
		profileMsgMaxCount.value=maxIndex;
		let currentCounter=parseInt(profileMsgCounter.value,10);
		if (!isInt(currentCounter)) { currentCounter=0; }
		if (profileReadBackwards.value!=0) {
  		    if (currentCounter<=0) {
    		        profileMsgCounter.value=maxIndex;
                    } else {
                        profileMsgCounter.value=currentCounter-1;
                    }
                } else {
                    if (currentCounter>=maxIndex) {
                        profileMsgCounter.value=0;
                    } else {
                        profileMsgCounter.value=currentCounter+1;
                    }
                } if (maxIndex>=0&&profileMsgCounter.value>=0&&profileMsgCounter.value<=maxIndex) {
  		    profileMsgCurrent.value=messageValues[profileMsgCounter.value];
		} else {
  		    profileMsgCurrent.value="";
		} $('#showUsUrgent').text(profileMsgCurrent.value);
            } if (profileLoop.value!=profilePostBackEff.value) {
                if (profileLoop.value!=0) {
                    playAudio(backgroundPlayer,profileBackgroundSound.value);
                } else { pauseAudio(backgroundPlayer); }
            } profilePostBackEff.value=profileLoop.value;
            document.querySelector(':root').style.setProperty('--bicolor',alphaHex(profileBackColor.value,profileOpacity.value)); $('#powerButton').attr('src',profilePrefix.value+'power.webp');
            $('#buttonObserve').attr('src',profilePrefix.value+'power.webp');
            $('#buttonSpectate').attr('src',profilePrefix.value+'unpower.webp');
	    $('#buttonAdd').attr('src',profilePrefix.value+'plus.webp');
            $('#buttonRemove').attr('src',profilePrefix.value+'min.webp');
	    $('#buttonTrash').attr('src',profilePrefix.value+'trash.webp');
            $('#buttonDelete').attr('src',profilePrefix.value+'error.webp');
	    if ((profileMenuView.value=='thumb')||(profileMenuView.value=='thumbnail')||(profileMenuView.value=='thumbs')||(profileMenuView.value=='thumbnails')) {
		$('#buttonMenu').attr('src',profilePrefix.value+'thumb.webp');
	    } else if ((profileMenuView.value=='icon')||(profileMenuView.value=='icons')||(profileMenuView.value=='menu')||(profileMenuView.value=='grid')) {
		$('#buttonMenu').attr('src',profilePrefix.value+'menu.webp');
	    } else {
		$('#buttonMenu').attr('src',profilePrefix.value+'list.webp');
	    } $('#buttonUpdate').attr('src',profilePrefix.value+'world.webp');
            $('#buttonRequestLock').attr('src',profilePrefix.value+((requestLock.value!='false')?'lock.webp':'key.webp'));
            $('#buttonMorseLock').attr('src',profilePrefix.value+((profileMorse.value!=0)?'key.webp':'lock.webp'));
            $('#buttonAutoplay').attr('src',profilePrefix.value+((profileAutoplay.value!=0)?'autopause.webp':'autoplay.webp'));
            $('#buttonSlideshow').attr('src',profilePrefix.value+((profileBackground.value!='')?'image.webp':((profileSlideshow.value!=0)?'speed.webp':'time.webp')));
            $('#buttonShuffle').attr('src',profilePrefix.value+((profileShuffle.value!=0)?'shuffle.webp':'update.webp'));
            $('#buttonPlay').attr('src',profilePrefix.value+((audioPlayer.paused!=true)?'pause.webp':((profilePlayBackwards.value!=0)?'playback.webp':'play.webp')));
            $('#buttonPrev').attr('src',profilePrefix.value+'prev.webp');
            $('#buttonNext').attr('src',profilePrefix.value+'next.webp');
	    $('#buttonRewind').attr('src',profilePrefix.value+'rew.webp');
            $('#buttonFastForward').attr('src',profilePrefix.value+'ff.webp');
	    $('#buttonSwitchBase64').attr('src',profilePrefix.value+((profileBase64.value!=0)?'key.webp':'lock.webp'));
	    $('#buttonSwitchContext').attr('src',profilePrefix.value+((profileContext.value!=0)?'menu.webp':'list.webp'));
	    $('#buttonAIFileForm').attr('src',profilePrefix.value+'open.webp');
            $('#buttonSearch').attr('src',profilePrefix.value+'search.webp');
            $('#buttonReplace').attr('src',profilePrefix.value+'text.webp');
            $('#buttonReplaceAll').attr('src',profilePrefix.value+'copy.webp');
            $('#buttonNew').attr('src',profilePrefix.value+'new.webp');
            $('#buttonOpen').attr('src',profilePrefix.value+'open.webp');
            $('#buttonSave').attr('src',profilePrefix.value+'save.webp');
            $('#buttonEnter').attr('src',profilePrefix.value+'return.webp');
	    $('#buttonFormEnter').attr('src',profilePrefix.value+'return.webp');
	    $('#buttonParamEnter').attr('src',profilePrefix.value+'return.webp');
            $('#buttonKeyboard').attr('src',profilePrefix.value+'keyboard.webp');
	    $('#buttonFormKeyboard').attr('src',profilePrefix.value+'keyboard.webp');
	    $('#buttonParamKeyboard').attr('src',profilePrefix.value+'keyboard.webp');
            $('#buttonBackspace').attr('src',profilePrefix.value+'backspace.webp');
	    $('#buttonFormBackspace').attr('src',profilePrefix.value+'backspace.webp');
	    $('#buttonParamBackspace').attr('src',profilePrefix.value+'backspace.webp');
            $('#buttonEscape').attr('src',profilePrefix.value+((profileIsModeNull.value!=0)?'forward.webp':'escape.webp'));
            $('#buttonBackward').attr('src',profilePrefix.value+'escape.webp');
	    $('#buttonForward').attr('src',profilePrefix.value+'forward.webp');
	    $('#buttonAuthState').attr('src',profilePrefix.value+((authstate())?'user.webp':'anonym.webp'));
            $('#buttonAuthLogin').attr('src',profilePrefix.value+'user.webp');
	    $('#buttonAuthSignup').attr('src',profilePrefix.value+'book.webp');
            if (((profileObserve.value!=0)&&(profileSpectate.value!=0))||((profileObserve.value!=0)&&(profileSpectate.value==0))) {
                $('#powerButton').show(); $('.panel').hide();
                $('.customPanel').hide(); $('.upperGap').hide();
                $('.lowerGap').hide(); $('.topbar').hide();
            } else {
                if ((profileObserve.value==0)&&(profileSpectate.value!=0)) {
                    $('#powerButton').hide(); $('.panel').hide();
                    $('.customPanel').hide(); $('.upperGap').hide();
                    $('.lowerGap').hide(); $('.topbar').show();
                } else {
                    $('#powerButton').hide(); $('.panel').show();
                    $('.customPanel').show(); if (authstate()) {
		        $('.upperGap').show();
                    } else {
			$('.upperGap').hide();
		    } if (profileIsModeNull.value!=0) {
			$('.lowerGap').hide();
		    } else {
			$('.lowerGap').show();
		    } $('.topbar').show();
                }
            } document.querySelector(':root').style.setProperty('--marquee-animation','scrollMarquee '+profileMarquee.value+'s linear infinite');
            document.querySelector(':root').style.setProperty('--backdrop-filter',jsonarr(profileEffects.value)[0]);
            document.querySelector(':root').style.setProperty('--backdrop-opacity',jsonarr(profileEffects.value)[1]);
            document.querySelector(':root').style.setProperty('--overlay-before-bg',jsonarr(profileEffects.value)[2]);
            document.querySelector(':root').style.setProperty('--overlay-before-ani',jsonarr(profileEffects.value)[3]);
            document.querySelector(':root').style.setProperty('--overlay-after-bg',jsonarr(profileEffects.value)[4]);
            document.querySelector(':root').style.setProperty('--overlay-after-ani',jsonarr(profileEffects.value)[5]);
            if (requestMode.value=='messenger') {
                if (authstate()) {
                    msgBox.innerHTML='<p>'+messengerHTML(profileMyMessengerData.value)+'</p>';
                }
            } else if (requestMode.value=='current_time') {
		var partT=(pager(data,3)).split(' ')[0];
		var partN=(pager(data,3)).split(' ')[1];
		var partW=(pager(data,3)).split(' ')[2];
		var partD=(pager(data,3)).split(' ')[3];
		var partM=(pager(data,3)).split(' ')[4];
		var partH=partT.split(':')[0];
		var partI=partT.split(':')[1];
		var partS=partT.split(':')[2];
		drawClock(partH,partI,partS,partN,partW,partD,partM);
            } else if (requestMode.value=='font_book') {
                fontBook24Pt.innerText=fontBook22Pt.innerText=fontBook20Pt.innerText=fontBook18Pt.innerText=fontBook16Pt.innerText=fontBook14Pt.innerText=(testFont.value!='')?testFont.value:profilePangram.value;
            } else if (requestMode.value=='sticky_notes') {
                if (authstate()) {
                    notesMenu.innerHTML='<p align="center" class="block">'+notebookHTML(profileMetaList.value)+'</p>';
                }
            }
        }
    });
}
function visual_effects() {
    document.querySelector(':root').style.setProperty('--grad-fore',profileGradientFore.value+'deg');
    document.querySelector(':root').style.setProperty('--grad-input',profileGradientInput.value+'deg');
    document.querySelector(':root').style.setProperty('--grad-button',profileGradientButton.value+'deg');
    document.querySelector(':root').style.setProperty('--backsize',profileBackSize.value+'pt');
    document.querySelector(':root').style.setProperty('--foresize',profileForeSize.value+'pt');
    document.querySelector(':root').style.setProperty('--inputsize',profileInputSize.value+'pt');
    document.querySelector(':root').style.setProperty('--head1size',profileHead1Size.value+'pt');
    document.querySelector(':root').style.setProperty('--head2size',profileHead2Size.value+'pt');
    document.querySelector(':root').style.setProperty('--head3size',profileHead3Size.value+'pt');
    document.querySelector(':root').style.setProperty('--dispsize',profileDispSize.value+'pt');
    document.querySelector(':root').style.setProperty('--priv1size',profilePriv1Size.value+'pt');
    document.querySelector(':root').style.setProperty('--priv2size',profilePriv2Size.value+'pt');
    document.querySelector(':root').style.setProperty('--priv3size',profilePriv3Size.value+'pt');
    document.querySelector(':root').style.setProperty('--backcolor',profileBackColor.value);
    document.querySelector(':root').style.setProperty('--forecolor',profileForeColor.value);
    document.querySelector(':root').style.setProperty('--inputcolor',profileInputColor.value);
    document.querySelector(':root').style.setProperty('--backtextcolor',profileBackTextColor.value);
    document.querySelector(':root').style.setProperty('--foretextcolor',profileForeTextColor.value);
    document.querySelector(':root').style.setProperty('--inputtextcolor',profileInputTextColor.value);
    document.querySelector(':root').style.setProperty('--blankcolor',profileBlankColor.value);
    document.querySelector(':root').style.setProperty('--blanktextcolor',profileBlankTextColor.value);
    document.querySelector(':root').style.setProperty('--arcforecolor',profileArcForeColor.value);
    document.querySelector(':root').style.setProperty('--arcinputcolor',profileArcInputColor.value);
    document.querySelector(':root').style.setProperty('--qucolor',(profileBackColor.value).slice(0,7)+'00');
    document.querySelector(':root').style.setProperty('--image-opacity',profileImageOpacity.value);
    document.querySelector(':root').style.setProperty('--image-opacity_hover',profileImageOpacityHover.value);
    document.querySelector(':root').style.setProperty('--thumb-opacity',profileThumbOpacity.value);
    document.querySelector(':root').style.setProperty('--thumb-opacity_hover',profileThumbOpacityHover.value);
    document.querySelector(':root').style.setProperty('--border-radius',profileBorderRadius.value);
    document.querySelector(':root').style.setProperty('--text-border-radius',profileTextBorderRadius.value);
    document.querySelector(':root').style.setProperty('--box-shadow',profileBoxShadow.value);
    document.querySelector(':root').style.setProperty('--text-box-shadow',profileTextBoxShadow.value);
    document.querySelector(':root').style.setProperty('--text-shadow',profileTextShadow.value);
    document.querySelector(':root').style.setProperty('--gradient-fore','linear-gradient('+profileGradientFore.value+'deg, '+profileForeColor.value+' 0%, '+profileArcForeColor.value+' 100%)');
    document.querySelector(':root').style.setProperty('--gradient-input','linear-gradient('+profileGradientInput.value+'deg, '+profileInputColor.value+' 0%, '+profileArcInputColor.value+' 100%)');
    $('.power').css('background','linear-gradient('+profileGradientButton.value+'deg, '+profileForeColor.value+' 0%, '+profileArcForeColor.value+' 100%)');
    document.querySelector(':root').style.setProperty('--blur-filter','blur('+profileBlur.value+'px) brightness('+profileBrightness.value+'%) saturate('+profileSaturation.value+'%) contrast('+profileContrast.value+'%) sepia('+profileSepia.value+'%) grayscale('+profileGrayscale.value+'%) hue-rotate('+profileHue.value+'deg)');
    document.querySelector(':root').style.setProperty('--filter','none');
    if (requestMode.value=='visual_effects') {
        opacityInd.value=profileOpacity.value;
        blurInd.value=profileBlur.value+'px';
        brightnessInd.value=profileBrightness.value+'%';
        saturationInd.value=profileSaturation.value+'%';
        contrastInd.value=profileContrast.value+'%';
        sepiaInd.value=profileSepia.value+'%';
        grayInd.value=profileGrayscale.value+'%';
        hueInd.value=profileHue.value+'deg';
    }
}
function wallpaper_engine() {
    $.ajax({
        url: 'wallpaper_engine.php',
        type: 'GET',
        data: { mode: requestMode.value },
        success: function(data) {
            $('body').css('background-image','url('+pager(data,2)+')');
            document.querySelector(':root').style.setProperty('--position',profilePosition.value);
            document.title=pager(data,9)+' · '+pager(data,0)+' (@'+profileSessionID.value+') · '+localizedPkg('eurohouse','title');
            var faviconList=document.querySelectorAll('link[rel="icon"], link[rel="shortcut icon"]'); faviconList.forEach(function(element) {
	        element.setAttribute('href',pager(data,4));
            }); $('#showUserAvatarBadgeTop').attr('src',pager(data,4)); $('#showUserAvatarBadgeBottom').attr('src',pager(data,4)); $('#showIconThemeBadge').attr('src',pager(data,10)+'home.webp'); 
$('#showUserTypeBadge').attr('src',profilePrefix.value+((profileType.value=='entity')?'home.webp':'user.webp')); var headPageNum=(profileFace.value!=0)?0:6;
            var bodyPageNum=(profileFace.value!=0)?1:7;
	    var avatarPageNum=(profileFace.value!=0)?3:5;
            if (profileIsModeNull.value!=0) {
                $('#showArticleHead').text(pager(data,headPageNum).toUpperCase());
                $('#showArticleBody').html(pager(data,bodyPageNum));
                $('#showArticleAvatar').attr('src',pager(data,avatarPageNum));
            } else {
                $('#showUsText').html(pager(data,bodyPageNum));
            }
        }
    });
}
</script>
