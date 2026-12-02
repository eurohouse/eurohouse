<script>
function superuser() {
    return ((profileIsSession.value!=false)&&(profileSessionID.value==profileSuperUserName.value));
}
function authstate() {
    return (profileIsSession.value!=false);
}
async function registerFont(fontFamily,url,unicodeRange) {
    const font=new FontFace(fontFamily,`url(${url})`,{ unicodeRange });
    await font.load(); document.fonts.add(font);
}
function systemUpdate(query) {
    var parts=query.toString('').split(' ');
    for (i=0; i<parts.length; i++) {
        get(parts[i],'i','');
    }
}
function obtainRepo(query) {
    var parts=query.toString('').split(' ');
    for (i=0; i<parts.length; i++) {
        get(parts[i],'i','','raw');
    }
}
class RecycleBin {
    move(name) {
        var itd=(superuser())?'rw':profileSessionID.value;
        data(profileSessionID.value+'_files/recycle_bin.json','put',name,'',itd,'re');
    }
    restore(name) {
        var itd=(superuser())?'rw':profileSessionID.value;
        data(profileSessionID.value+'_files/recycle_bin.json','unput',name,'',itd,'re');
    }
    destroy(name) {
        var itd=(superuser())?'rw':profileSessionID.value;
        data(profileSessionID.value+'_files/recycle_bin.json','drop',name,'',itd,'re');
    }
    clear() {
        var itd=(superuser())?'rw':profileSessionID.value;
        data(profileSessionID.value+'_files/recycle_bin.json','clear','','',itd,'re');
    }
} const recycleBin=new RecycleBin();
function isDarkMode() {
    return ((window.matchMedia)&&(window.matchMedia('(prefers-color-scheme: dark)').matches));
}
function alphaHex(hex='#000000',opa='IF') {
    return ('#'+((hex.substring(1,7)).toString())+(((hex.length>7)?(hex.substring(7,9)):((opa=='IF')?'00':((opa=='FI')?'FF':baseN.decbase(opa,'0123456789ABCDEF')))).toString())).toUpperCase();
}
function getRequestData() {
    var obj={
        <?php $iter=0; foreach ($request as $key=>$value) {
            echo "'".$key."': request".snakeToCamel($key).".value".((count($request)==($iter-1))?'':','); $iter++;
        } $iter=0; ?>
    }; return obj;
}
function postRequestData() {
    var obj={
        <?php $iter=0; foreach ($postRequest as $key=>$value) {
            echo "'".$key."': postRequest".snakeToCamel($key).".value".((count($postRequest)==($iter-1))?'':','); $iter++;
        } $iter=0; ?>
    }; return obj;
}
function setupSubscrData() {
    var obj={
        <?php $iter=0; foreach ($settings['subscriptions'] as $key=>$value) {
            echo "'".$key."': profileSetupSubscr".snakeToCamel($key).".value".((count($settings['subscriptions'])==($iter-1))?'':','); $iter++;
        } $iter=0; ?>
    }; return obj;
}
function setupUserData() {
    var obj={
        <?php $iter=0; foreach ($settings['defaults'] as $key=>$value) {
            echo "'".$key."': profileSetup".snakeToCamel($key).".value".((count($settings['defaults'])==($iter-1))?'':','); $iter++;
        } $iter=0; ?>
    }; return obj;
}
function subscrData() {
    var obj={
        <?php $iter=0; foreach ($subscr as $key=>$value) {
            echo "'".$key."': profileSubscription".snakeToCamel($key).".value".((count($subscr)==($iter-1))?'':','); $iter++;
        } $iter=0; ?>
    }; return obj;
}
function userdata() {
    var obj={
        <?php $iter=0; foreach ($settings['defaults'] as $key=>$value) {
            echo "'".$key."': profile".snakeToCamel($key).".value".((count($settings['defaults'])==($iter-1))?'':','); $iter++;
        } $iter=0; ?>
    }; return obj;
}
function subscribe(ent,val) {
    var obj=subscrData(); const setup=setupSubscrData();
    if (notNull(setup[ent])) { obj[ent]=val; }
    const sortedObj=Object.fromEntries(
        Object.entries(obj).sort(([keyA],[keyB])=>keyA.localeCompare(keyB))
    ); set(profileSessionID.value+'_files/subscription.json',JSON.stringify(sortedObj),'rw');
    <?php foreach ($subscr as $key=>$value) {
        echo "profileSubscription".snakeToCamel($key).".value = obj['".$key."'];";
    } ?>
}
function setdata(ent,val) {
    var obj=userdata(); const setup=setupUserData();
    if (notNull(setup[ent])) {
        obj[ent]=val;
        if ((ent=='numeric')&&(obj[ent].length<2)) { obj[ent]='01'; }
	if ((ent=='separator')&&(obj[ent].length<1)) { obj[ent]=' '; }
    } const sortedObj=Object.fromEntries(
        Object.entries(obj).sort(([keyA],[keyB])=>keyA.localeCompare(keyB))
    ); set(profileSessionID.value+'_files/profile.json',JSON.stringify(sortedObj),'rw');
    <?php foreach ($settings['defaults'] as $key=>$value) {
        echo "profile".snakeToCamel($key).".value=obj['".$key."'];";
    } ?> if (ent=='font_ascii') { registerFont('euro',val,'U+0000-007F'); }
    if (ent=='font_latin') { registerFont('euro',val,'U+0080-00FF'); }
    if (ent=='font_phone') { registerFont('euro',val,'U+0100-036F'); }
    if (ent=='font_greek') { registerFont('euro',val,'U+0386-03CE'); }
    if (ent=='font_cyril') { registerFont('euro',val,'U+0400-045F'); }
    if (ent=='font_arabi') { registerFont('euro',val,'U+0600-077F'); }
    if (ent=='font_korea') { registerFont('euro',val,'U+1100-11FF, U+3100-318F, U+A000-D7A3'); }
    if (ent=='font_japan') { registerFont('euro',val,'U+2E80-30FF, U+3190-4DFF, U+D7A4-FB1C'); }
    if (ent=='font_other') { registerFont('euro',val,'U+0370-0385, U+03CF-03FF, U+0460-05FF, U+0590-05FF, U+0780-10FF, U+1200-25FF, U+2700-2E7F, U+4E00-9FFF, U+FB1D-1F2FF, U+1F650-1F67F, U+1F700-10FFFF'); }
    if (ent=='font_emoji') { registerFont('euro',val,'U+2600-26FF, U+1F300-1F64F, U+1F680-1F6FF'); }
    if (ent=='audio_volume') { audioPlayer.volume=val; }
    if (ent=='audio_speed') { audioPlayer.playbackRate=val; }
    if (ent=='dropdown_align') {
        wallpaperCollection.style.textAlign=val;
    } if (ent=='preserves_pitch') {
        audioPlayer.preservesPitch=(val!=0)?true:false;
    } if (requestMode.value=='sticky_notes') {
        if (ent=='numeric') { myNotesRad.value=val; }
    } if (requestMode.value=='album_tracklist') {
        if ((ent=='album')||(ent=='album_columns')||(ent=='units')) {
            albumCollectionHTML();
        } else if ((ent=='playlist')||(ent=='playlist_columns')) {
	    playlistCollectionHTML();
	}
    } if (requestMode.value=='media_player') {
        if (ent=='video_volume') { video.volume=val; }
        if (ent=='video_speed') { video.playbackRate=val; }
        if (ent=='preserves_pitch') {
            video.preservesPitch=(val!=0)?true:false;
        }
    } if (requestMode.value=='volume_control') {
        if (ent=='audio_volume') {
            audioVolInd.value=superRound(100*val)+'%'; audioVolRange.value=val;
        } if (ent=='audio_speed') {
            audioRatInd.value=superRound(100*val)+'%'; audioRatRange.value=val;
        } if (ent=='video_volume') {
            videoVolInd.value=superRound(100*val)+'%'; videoVolRange.value=val;
        } if (ent=='video_speed') {
            videoRatInd.value=superRound(100*val)+'%'; videoRatRange.value=val;
        }
    } if (requestMode.value=='visual_effects') {
        if (ent=='opacity') { opacityRange.value=val; }
        if (ent=='blur') { blurRange.value=val; }
        if (ent=='brightness') { brightnessRange.value=val; }
        if (ent=='saturation') { saturationRange.value=val; }
        if (ent=='contrast') { contrastRange.value=val; }
        if (ent=='sepia') { sepiaRange.value=val; }
        if (ent=='grayscale') { grayscaleRange.value=val; }
        if (ent=='hue') { hueRange.value=val; }
    }
}
function subscription(id) {
    var objData=((jsonarr(profileSubscriptions.value)!==undefined)&&(jsonarr(profileSubscriptions.value)!==null))?jsonarr(profileSubscriptions.value):{}; var dataSel=Object.values(objData[id]||{});
    return ((dataSel!==undefined)&&(dataSel!==null))?dataSel:[];
}
function metadata() { return jsonarr(profileMetaData.value); }
function setmeta(ent,val) {
    var obj=metadata(); obj[ent]=val;
    set(profileSessionID.value+'_files/metadata.json',JSON.stringify(obj),'rw');
}
function delmeta(ent) {
    var obj=metadata(); if (Object.keys(obj).length>1) {
	delete obj[ent];
    } else {
	obj[ent]='';
    } set(profileSessionID.value+'_files/metadata.json',JSON.stringify(obj),'rw');
}

(function () {
    // --- защита от повторного запуска: чистим всё, что уже было ---
    if (window.__clockTimer) clearInterval(window.__clockTimer);
    window.removeEventListener('resize', window.__clockResize || function(){});

    document.querySelectorAll('.clock-holder, .clock-box, .clock-wrapper')
        .forEach(el => el.remove());
    document.querySelectorAll('#clockCanvas').forEach(el => el.remove());

    // --- находим пустой див-держатель; если его нет, ставим перед "ИСО 8601" ---
    let holder = document.getElementById('clockHolder');
    if (!holder) {
        holder = document.createElement('div');
        const iso = Array.from(document.querySelectorAll('a,div,span,b'))
            .find(el => el.childElementCount === 0 && /ИСО\s*8601/i.test(el.textContent.trim()));
        if (iso) {
            iso.parentElement.insertBefore(holder, iso);
        } else {
            document.body.appendChild(holder);
        }
    }

    // --- стили держателя: обычный элемент в потоке, по центру ---
    holder.className = '';
    holder.id = 'clockHolder';
    holder.style.cssText = [
        'display: block',
        'width: 22vh',
        'height: 22vh',
        'margin: 10px auto',
        'position: relative',
        'box-sizing: border-box'
    ].join(';');

    holder.innerHTML = '<canvas id="clockCanvas"></canvas>';
    const canvas = document.getElementById('clockCanvas');
    canvas.style.cssText = 'display:block;width:100%;height:100%;';

    // --- рисование ---
    function drawClock(hours, minutes, seconds) {
        const cssSize = Math.floor(holder.clientWidth);
        if (cssSize < 10) return;

        if (canvas.width !== cssSize) {
            canvas.width = cssSize;
            canvas.height = cssSize;
        }

        const ctx = canvas.getContext('2d');
        ctx.setTransform(1, 0, 0, 1, 0, 0);
        ctx.clearRect(0, 0, cssSize, cssSize);
        ctx.translate(cssSize / 2, cssSize / 2);

        const r = cssSize * 0.9 / 2;

        ctx.beginPath();
        ctx.arc(0, 0, r, 0, 2 * Math.PI);
        ctx.fillStyle = '#181818';
        ctx.fill();
        ctx.lineWidth = r * 0.04;
        ctx.strokeStyle = '#d4af37';
        ctx.stroke();

        for (let i = 0; i < 60; i++) {
            const angle = (i * Math.PI) / 30;
            const isHourMark = i % 5 === 0;
            ctx.save();
            ctx.rotate(angle);
            ctx.beginPath();
            ctx.moveTo(0, -r * 0.92);
            ctx.lineTo(0, -r * (isHourMark ? 0.80 : 0.87));
            ctx.lineWidth = isHourMark ? r * 0.025 : r * 0.01;
            ctx.strokeStyle = isHourMark ? '#ffffff' : '#666666';
            ctx.stroke();
            ctx.restore();
        }

        ctx.font = `bold ${r * 0.14}px sans-serif`;
        ctx.fillStyle = '#e0e0e0';
        ctx.textBaseline = 'middle';
        ctx.textAlign = 'center';
        for (let num = 1; num <= 12; num++) {
            const ang = (num * Math.PI) / 6;
            ctx.fillText(num.toString(), Math.sin(ang) * r * 0.67, -Math.cos(ang) * r * 0.67);
        }

        const h = hours % 12;
        drawHand(ctx, ((h + minutes / 60 + seconds / 3600) * Math.PI) / 6, r * 0.5, r * 0.045, '#ffffff');
        drawHand(ctx, ((minutes + seconds / 60) * Math.PI) / 30, r * 0.75, r * 0.03, '#ffffff');
        drawHand(ctx, (seconds * Math.PI) / 30, r * 0.85, r * 0.012, '#e63946', r * 0.15);

        ctx.beginPath();
        ctx.arc(0, 0, r * 0.04, 0, 2 * Math.PI);
        ctx.fillStyle = '#d4af37';
        ctx.fill();
    }

    function drawHand(ctx, angle, length, width, color, tail = 0) {
        ctx.save();
        ctx.beginPath();
        ctx.lineWidth = width;
        ctx.lineCap = 'round';
        ctx.strokeStyle = color;
        ctx.rotate(angle);
        ctx.moveTo(0, tail);
        ctx.lineTo(0, -length);
        ctx.stroke();
        ctx.restore();
    }

    // --- перерисовка: параметры h, m, s; без них — текущее время ---
    window.redrawClock = function (h, m, s) {
        const now = new Date();
        drawClock(
            typeof h === 'number' ? h : now.getHours(),
            typeof m === 'number' ? m : now.getMinutes(),
            typeof s === 'number' ? s : now.getSeconds()
        );
    };

    // один тик на страницу, а не один на каждый AJAX-запуск
    window.__clockTimer = setInterval(() => redrawClock(), 1000);

    window.__clockResize = () => redrawClock();
    window.addEventListener('resize', window.__clockResize);

    redrawClock();
})();


function clearJournal(id,obj,name) {
    var resarr=(isObject(obj))?jsonarr(obj.value):jsonarr(obj);
    var lastElem=Object.keys(resarr).length-1; if (isInt(id)) {
        var absNum=Math.abs(id),numDiff=(lastElem-absNum);
        if (id<0) {
            for (i=0; i<absNum; i++) {
                if (notNull(resarr[Object.keys(resarr)[0]])) {
                    delete resarr[Object.keys(resarr)[0]];
                }
            }
        } else if (id>0) {
            for (i=lastElem; i>numDiff; i--) {
                if (notNull(resarr[Object.keys(resarr)[i]])) {
                    delete resarr[Object.keys(resarr)[i]];
                }
            }
        }
    } else {
        if (notNull(resarr[id])) { delete resarr[id]; }
    } set('./'+profileSessionID.value+'_files/'+name+'.json',encodeURIComponent(JSON.stringify(resarr)),'rw');
}
function openJournal(id,obj) {
    var resarr=(isObject(obj))?jsonarr(obj.value):jsonarr(obj);
    return (isObject(resarr[id]))?arrjson(resarr[id]):"{\"\":\"\"}";
}
class DataAutoLoader {
    forProfile(id) {
        if (id==profileSessionID.value) {
            var arr1=jsonarr(loadFile(id+'_files/profile.json'));
            for (idx in arr1) { setdata(idx,arr1[idx]); }
            omniListen((arr1['melody']),false,parseFloat(arr1['current']));
        }
    }
    forSubscripion(id) {
        if (id==profileSessionID.value) {
            var arr1=jsonarr(loadFile(id+'_files/subscription.json'));
            for (idx in arr1) { subscribe(idx,arr1[idx]); }
        }
    }
}
const dataAutoLoader=new DataAutoLoader();
class WebsiteBackupManager {
    backup() {
        if (superuser()) {
            var users=(profileUsersList.value).split(',');
            for (i=0; i<users.length; i++) {
                data('backup.json','pack',users[i]+'_files','','rw');
            }
        }
    }
    restore() {
        if (superuser()) {
            var users=Object.keys(jsonarr(loadFile('backup.json'))).map(key=>key.replace(/_files$/,'')); for (i=0; i<users.length; i++) {
                init_user(users[i]);
                data('backup.json','unpack',users[i]+'_files','','rw');
            } window.location.reload();
        }
    }
}
const websiteBackupManager=new WebsiteBackupManager();
class UserBackupManager {
    backup(usr) {
        data(usr+'_backup.json','pack',usr+'_files','','rw');
    }
    restore(usr) {
        data(usr+'_backup.json','unpack',usr+'_files','','rw');
        dataAutoLoader.forProfile(usr);
        dataAutoLoader.forSubscription(usr);
    }
}
const userBackupManager=new UserBackupManager();
class UserArchiveManager {
    archive(usr) {
        data(usr+'_archive.json','pack',usr+'_files','','rw');
    }
    markForDeletion(usr) {
        if (usr==profileSessionID.value) {
	    set(usr+'_files/~markedfordeletion','',usr);
        }
    }
    restore(usr) {
        data(usr+'_archive.json','unpack',usr+'_files','','rw');
        dataAutoLoader.forProfile(usr);
        dataAutoLoader.forSubscription(usr);
    }
}
const userArchiveManager=new UserArchiveManager();
function rename_user(id,to,pass=null) {
    if (to!='') {
        if (id!=to) {
	    init_user(to,pass);
            copy(id+'_files/profile.json',to+'_files/profile.json','rw');
            copy(id+'_files/subscription.json',to+'_files/subscription.json','rw');
            copy(id+'_files/metadata.json',to+'_files/metadata.json','rw');
            copy(id+'_files/recycle_bin.json',to+'_files/recycle_bin.json','rw');
            copy(id+'_files/visitors.json',to+'_files/visitors.json','rw');
copy(id+'_files/artificial_intelligence.json',to+'_files/artificial_intelligence.json','rw');
	    copy(id+'_files/embeddings.json',to+'_files/embeddings.json','rw');
            userArchiveManager.markForDeletion(id);
        } else { init_user(id,pass); }
    }
}
function init_user(id,pass=null) {
    if (id!='') {
        if (isLine(pass)) {
            mkdir('./'+id+'_files','rw');
            set(id+'_files/password',CryptoJS.SHA256(pass).toString(),'rw');
        } var msgData=jsonarr(openJournal(id,profileMessengerJSONs));
        if (!notNull(msgData)) {
            mkdir('./'+id+'_files','rw');
            set('./'+id+'_files/messenger.json',JSON.stringify({}),'rw');
        }
    }
}
function indexAvatars(id) {
    var obj=subscription(id),arr=[]; for (idx in obj) {
        if ((id=='avatar')||(id=='pictogram')) {
            arr.push(obj[idx].split('.')[1]);
        }
    } return arr;
}
class EurohouseEndToEndEncryption {
    encode(msg,usr='',abc='.-',dlm=' ') {
        return caesar.encode(msg,obfstr(CryptoJS.SHA256(usr).toString()),abc,dlm);
    }
    decode(msg,usr='',abc='.-',dlm=' ') {
        return caesar.decode(msg,obfstr(CryptoJS.SHA256(usr).toString()),abc,dlm);
    }
}
const EE2EE=new EurohouseEndToEndEncryption();
function readPlaylist() {
    var text=EE2EE.decode(profilePlaylist.value,profileSessionID.value,profileNumeric.value,profileSeparator.value);
    var arr=art=[]; var trim='';
    if ((text.includes('<'))&&(text.includes('>'))) {
        if (text.includes('|')) {
            arr=text.split('|'); for (idx in arr) {
                trim=arr[idx].replace(/[\<\>]/g,''); art.push(trim);
            }
        } else {
            trim=text.replace(/[\<\>]/g,'');
            if (trim!='') { art.push(trim); }
        }
    } return art;
}
function showPlaylist() {
    var arr=readPlaylist();
    return arr.map(item=>`<${item}>`).join('|');
}
function playlistNext(name) {
    var arr=readPlaylist();
    if (arr.indexOf('')>-1) {
        arr.splice(arr.indexOf(''),1);
    } if (arr.indexOf(' ')>-1) {
        arr.splice(arr.indexOf(' '),1);
    } if (arr.indexOf(name)>-1) {
        arr.splice(arr.indexOf(name),1);
    } else { arr.push(name); }
    return EE2EE.encode((arr.map(item=>`<${item}>`).join('|')),profileSessionID.value,profileNumeric.value,profileSeparator.value);
}
function populateIpStats(requestIp='',request='') {
    if (requestMode.value=='statistics') {
        let vocEntry=localizedVocWord();
        const tableElem=document.getElementById('ipTable');
        const tableBody=document.getElementById('ipData');
	tableElem.setAttribute('class','wrapper'); tableBody.innerHTML='';
        const existingTfoot=document.getElementById('ipFoot');
        if (existingTfoot) { existingTfoot.remove(); }
        const ipTab=jsonarr(profileMyVisitorsData.value);
        let count=Object.keys(ipTab).length;
        if (request!='') {
            for (const ipElem in ipTab) {
                if (!(ipTab[ipElem]['platform']+' '+ipTab[ipElem]['browser']).toString().toLowerCase()
		.includes(request.toString().toLowerCase())) {
                    delete ipTab[ipElem];
                }
	    }
        } Object.keys(ipTab).forEach(ipElem=>{
            const row=tableBody.insertRow();
	    const socketCell=row.insertCell();
            socketCell.textContent=ipTab[ipElem]['socket'];
	    if (requestIp&&ipTab[ipElem]['socket']?.toString()===requestIp.toString()) {
                socketCell.style.textDecoration='underline';
            } row.insertCell().textContent=ipTab[ipElem]['platform'];
	    row.insertCell().textContent=ipTab[ipElem]['browser'];
        }); const tfoot=document.createElement('tfoot');
        tfoot.id='ipFoot'; const footerRow=tfoot.insertRow();
        const footerCell=footerRow.insertCell(); footerCell.colSpan=3;
        footerCell.style.textAlign='center';
        footerCell.style.fontWeight='normal';
        footerCell.style.padding='10px';
        footerCell.textContent=`${vocEntry} ${count}`;
        tableElem.appendChild(tfoot);
    }
}
function playlistCollectionHTML() {
    if (requestMode.value=='album_tracklist') {
        var playlist=readPlaylist(); var line=fu0=enc='';
        plCol=((isMobileUserAgent())?1:profilePlaylistColumns.value);
        for (idx in playlist) {
	    enc=encodeURIComponent(playlist[idx]).replace(/[!'()*.,_~-]/g,(char)=>{
    		return '%'+char.charCodeAt(0).toString(16).toUpperCase();
  	    }); fu0="setdata(&#34;playlist&#34;,playlistNext(&#34;"+enc+"&#34;));";
            line+="<a href='javascript:soundClick(); "+fu0+"'>"+(parseInt(idx)+1)+'. '+playlist[idx]+"</a><br>";
        } currentPlaylist.innerHTML=line;
        currentPlaylist.setAttribute('style','-webkit-columns:'+plCol+';-moz-columns:'+plCol+';columns:'+plCol+';');
    }
}
function albumCollectionHTML() {
    if (requestMode.value=='album_tracklist') {
        var prefix=title=line=collection='';
	var avatars=indexAvatars(profileAlbum.value);
        var album=subscription(profileAlbum.value);
        var fu0=fu1=enc='',epr=profilePrefix.value; var albCol=((((profileAlbum.value=='avatar')||(profileAlbum.value=='pictogram'))||(isMobileUserAgent()))?1:profileAlbumColumns.value); if (profileAlbum.value=='music') {
            for (idx in album) {
		enc=encodeURIComponent(album[idx]).replace(/[!'()*.,_~-]/g,(char)=>{
    		    return '%'+char.charCodeAt(0).toString(16).toUpperCase();
  		}); fu0="setdata(&#34;playlist&#34;,playlistNext(&#34;"+enc+"&#34;));";
                line+="<a href='javascript:soundClick(); "+fu0+"'>"+(parseInt(idx)+1)+'. '+album[idx]+"</a><br>";
            }
        } else if (profileAlbum.value=='sound') {
            for (idx in album) {
                line+="<a href='javascript:omniListen(%22"+encodeURIComponent(album[idx])+"%22,true);'>"+album[idx]+"</a><br>";
            }
        } else if (profileAlbum.value=='font') {
            for (idx in album) {
                line+="<a href='javascript:omniRead(%22font_book%22,%22"+encodeURIComponent(album[idx])+"%22,%22"+requestLock.value+"%22);'>"+album[idx]+"</a><br>";
            }
        } else if (profileAlbum.value=='background') {
            for (idx in album) {
                prefix=album[idx].split('.')[0]; title=localizedPkg(prefix,'title');
                line+="<a href='javascript:omniPath("+prefix+".collection.json%22,%22%22,%22false%22);'>"+title+"</a><br>";
            }
        } else if (profileAlbum.value=='avatar') {
            prefix=profileAvaPrefix.value; for (idx in avatars) {
                line+="<input type='image' class='power' src='"+prefix+avatars[idx]+".webp' title='"+avatars[idx]+"' onclick='setdata(&#34;avatar&#34;,&#34;"+avatars[idx]+"&#34;);'>";
            }
        } else if (profileAlbum.value=='pictogram') {
            prefix=profilePrefix.value; for (idx in avatars) {
                line+="<input type='image' class='power' src='"+prefix+avatars[idx]+".webp' title='"+(avatars[idx].toUpperCase())+"' onclick='setdata(&#34;mode&#34;,&#34;"+avatars[idx]+"&#34;);'>";
            }
        } currentAlbumList.innerHTML=line;
        currentAlbumList.setAttribute('style','-webkit-columns:'+albCol+';-moz-columns:'+albCol+';columns:'+albCol+';text-align:'+(((profileAlbum.value=='avatar')||(profileAlbum.value=='pictogram'))?'center':'left')+';');
    }
}
function filterMessages(rawJSONData) {
    var arr=jsonarr(rawJSONData),uid=profileSessionID.value;
    var newArr=hbio={},hbin=hkin='';
    if ((profileFind.value=='#')||(profileFind.value=='')) {
        for (el in arr) {
            hbin=EE2EE.decode(arr[el],uid,'.-',' / ');
            hkin=EE2EE.decode(el,uid,'.-',' / ');
            newArr[hkin]=(profileMorse.value!=0)?arr[el]:hbin;
        }
    } else {
        var arrRegex=XRegExp('(\\#(\\@|\\p{L}|\\p{N}|\\:)+)','g');
	    var repRegex=XRegExp('(\\#+)','g');
        var wordArr=XRegExp.match(profileFind.value,arrRegex);
        for (el in arr) {
            if (wordArr!==null) {
                for (item in wordArr) {
                    hbin=EE2EE.decode(arr[el],uid,'.-',' / ');
                    hkin=EE2EE.decode(el,uid,'.-',' / ');
                    hbio=XRegExp.replace(wordArr[item],repRegex,'');
                    if (hbin.toLowerCase().includes(hbio.toLowerCase())) {
                        newArr[hkin]=(profileMorse.value!=0)?arr[el]:hbin;
                    }
                }
            }
        }
    } return newArr;
}
function messengerHTML(rawJSONData) {
    var arr=filterMessages(rawJSONData),ard=fu0=fu1=fu2='';
    var usr=profileSessionID.value,epr=profilePrefix.value;
    for (el in arr) {
        fu0="clearJournal(&#39;"+EE2EE.encode(el,usr,'.-',' / ')+"&#39;,&#39;"+profileMyMessengerData.value+"&#39;,&#39;messenger&#39;);";
        fu1="clip(&#39;"+arr[el]+"&#39;);";
        fu2="(sequentialPlayer.isPlaying!=false)?sequentialPlayer.stop():sequentialPlayer.playFullSequence(&#39;"+arr[el]+"&#39;);";
        ard="<p><input type='image' class='power' onmouseover='soundButton();' src='"+epr+"trash.webp"+"' onclick='soundClick(true); "+fu0+"'> "+el+((profileMorse.value!=0)?" <input type='image' class='power' onmouseover='soundButton();' src='"+epr+"play.webp"+"' onclick='soundClick(true); "+fu2+"'>":" <input type='image' class='power' onmouseover='soundButton();' src='"+epr+"copy.webp"+"' onclick='soundClick(true); "+fu1+"'>")+"<br>"+arr[el]+"</p>"+ard;
    } return ard;
}
function notebookHTML(str) {
    var arr=str.split(' | '),ard=arl=eld=elt='';
    var eln=profileNumeric.value,els=profileSeparator.value;
    var epr=profilePrefix.value; for (el in arr) {
        eld=arr[el],elt=caesar.decode(eld,'',eln,els);
        arl="<input type='button' onmouseover='soundButton();' style='width:80%;' onclick='openNote(&#34;"+elt+"&#34;,&#34;&#34;,&#34;"+eln+"&#34;);' value='"+elt+"'>";
        arl+="<input type='image' class='power' onmouseover='soundButton();' src='"+epr+"trash.webp"+"' onclick='deleteNote(&#34;"+elt+"&#34;,&#34;&#34;,&#34;"+eln+"&#34;);'>";
        ard=ard+arl+'<br>';
    } return ard;
}
function toIso8601(num) {
    var ob=new Date(num);
    return (ob.getUTCFullYear())+'-'+pad((ob.getUTCMonth()+1),-2)+'-'+pad((ob.getUTCDate()),-2)+' '+pad((ob.getUTCHours()),-2)+':'+pad((ob.getUTCMinutes()),-2)+':'+pad((ob.getUTCSeconds()),-2)+'.'+pad((ob.getUTCMilliseconds()),-3);
}
function arrangeMenu(list,item,delim=',',sort=false) {
    var arr=list.toString('').split(delim);
    if (arr.indexOf('')>-1) {
        arr.splice(arr.indexOf(''),1);
    } if (arr.indexOf(' ')>-1) {
        arr.splice(arr.indexOf(' '),1);
    } if (arr.indexOf(item)>-1) {
        arr.splice(arr.indexOf(item),1);
    } else { arr.push(item); }
    return (sort)?finarr(arr).join(delim):arr.join(delim);
}
function isInMenu(list,item) {
    var arr=list.toString('').split(',');
    return (arr.indexOf(item)>-1);
}
function localizedPkg(id,ent='title') {
    var mono=loadFile(id+'.package.json',ent);
    var lang=profileUnits.value;
    var trans=loadFile(id+'.package.json','language/'+lang+'/'+ent);
    return (notBlank(trans))?trans:((notBlank(mono))?mono:id);
}
function localizedVocWord(ent='Total elements:') {
    var lang=profileUnits.value;
    var trans=loadFile('settings.json','vocabulary/'+lang+'/'+ent);
    return (notBlank(trans))?trans:ent;
}
function localizedTitle(id,ent='title') {
    var mono=loadFile(id+'_files/profile.json',ent);
    var lang=loadFile(id+'_files/profile.json','units');
    var trans=loadFile(id+'_files/profile.json',ent+'s');
    var tranArr=strarr(trans,'; ',': ');
    var tranStep=(notNull(tranArr[lang]))?tranArr[lang]:mono;
    return (tranStep.includes(' | '))?tranStep.split(' | ')[0]:tranStep;
}
function processMessage(arr,sen,rec,msg='',index=0) {
    arr[EE2EE.encode(localizedTitle(sen)+' (@'+sen+') · '+toIso8601(Date.now()+index*1000)+' UTC',rec,'.-',' / ')]=EE2EE.encode(replaceLineBreaks(msg),rec,'.-',' / '); return arr;
}
function compose(usr,msg) {
    var addr=(msg!=null)?msg.match(/(@\w*)/g):'';
    var id=msgPart='',msgbox={},msgLines=[]; if (addr!=null) {
        for (elem in addr) {
            id=addr[elem].replace('@',''); init_user(id);
            msgbox=openJournal(id,profileMessengerJSONs);
            msgarr=jsonarr(msgbox); if (msg.match(/\r?\n/)!=null) {
                msgLines=msg.split(/\r?\n/);
                for (var j=0; j<msgLines.length; j++) {
                    msgPart=msgLines[j]; msgarr=processMessage(msgarr,usr,id,msgPart,j);
                }
            } else {
                msgarr=processMessage(msgarr,usr,id,msg);
            } set('./'+id+'_files/messenger.json',(JSON.stringify(msgarr)),'rw');
        }
    } else {
        msgbox=openJournal(usr,profileMessengerJSONs);
        msgarr=jsonarr(msgbox); if (msg.match(/\r?\n/)!=null) {
            msgLines=msg.split(/\r?\n/);
            for (var j=0; j<msgLines.length; j++) {
                msgPart=msgLines[j]; msgarr=processMessage(msgarr,usr,usr,msgPart,j);
            }
        } else {
            msgarr=processMessage(msgarr,usr,usr,msg);
        } set('./'+usr+'_files/messenger.json',(JSON.stringify(msgarr)),'rw');
    }
}
function replayVideo(obj) {
    obj.pause(); obj.load(); obj.play();
    setdata('preserves_pitch',profilePreservesPitch.value);
    setdata('video_volume',profileVideoVolume.value);
    setdata('video_speed',profileVideoSpeed.value);
}
function omniListen(input,scratch=false,pos=false) {
    playAudio(audioPlayer,input); var dur=profileDuration.value;
    if ((isNum(pos))&&(!isNaN(dur))&&(isFinite(dur))) {
        audioPlayer.currentTime=(pos<0)?(parseFloat(dur)-Math.abs(parseFloat(pos))):parseFloat(pos);
    } else {
        if (scratch) { audioPlayer.currentTime=0;
        } else { audioPlayer.currentTime=parseFloat(profileCurrent.value); }
    } setdata('melody',EE2EE.encode(input,profileSessionID.value,profileNumeric.value,profileSeparator.value));
    setdata('preserves_pitch',profilePreservesPitch.value);
    setdata('audio_volume',profileAudioVolume.value);
    setdata('audio_speed',profileAudioSpeed.value);
}
function omniPlaylist(mode=0) {
    var music=subscription('music');
    var playlist=EE2EE.decode(profilePlaylist.value,profileSessionID.value,profileNumeric.value,profileSeparator.value);
    var next=readPlaylist();
    var melody=EE2EE.decode(profileMelody.value,profileSessionID.value,profileNumeric.value,profileSeparator.value);
    var index=arraySearch(((melody.startsWith(requestPath.value+'/'))?melody.replace(requestPath.value+'/',''):melody),music);
    if (playlist!='') {
        if (next[0]!='') {
            omniListen(next[0],true);
        } setdata('playlist',playlistNext(next[0]));
    } else {
        if (mode==-1) {
            omniListen((((index>=(music.length-1))||(index===false))?music[0]:music[parseInt(index)+1]),true);
        } else if (mode==-2) {
            omniListen((((index<=0)||(index===false))?music[music.length-1]:music[parseInt(index)-1]),true);
        } else if (mode==1) {
            omniListen(music[rand(0,music.length)],true);
        } else { omniListen(melody,true); }
    }
}
function omniPause() { pauseAudio(audioPlayer); }
function savePlayState() { setdata('current',audioPlayer.currentTime); }
function soundButton(bulk=false) {
    if (bulk!=false) {
        playAudio(soundPlayer,profileFocusSound.value);
    } else {
        if (profileMute.value==0) {
            playAudio(soundPlayer,profileFocusSound.value);
        }
    }
}
function soundClick(bulk=false) {
    if (bulk!=false) {
        playAudio(soundPlayer,profileClickSound.value);
    } else {
        if (profileMute.value==0) {
            playAudio(soundPlayer,profileClickSound.value);
        }
    }
}
function handleInput(val,bulk=false) {
    if (bulk!=false) {
        playAudio(typePlayer,profileTypeSound.value);
    } else {
        if (val.length==0) {
            playAudio(errorPlayer,profileErrorSound.value);
        }
    }
}
</script>
