function isLocalhost() {
    const hostname=window.location.hostname;
    return (hostname==='localhost'||hostname==='127.0.0.1'||hostname==='::1'||hostname.startsWith('192.168.')||hostname.startsWith('10.')||hostname.startsWith('172.'));
}
function isMobileUserAgent() {
    return (/Mobi|Android|iPhone/i.test(navigator.userAgent));
}
function isTouchDevice() {
    return (('ontouchstart' in window)||(navigator.maxTouchPoints>0));
}
function sleep(ms=1000) {
    return new Promise(resolve=>setTimeout(resolve,ms));
}
const MM_TO_INCHES=25.4; const HPA_TO_INHG=0.02953; const SLEEP_DELAY=1000;
function getUnitSystem(isoCode) {
    if (/^(US|LR|MM|GB|UK)$/.test(isoCode)) return 'imperial';
    if (/^(UN|EU|AQ)$/.test(isoCode)) return 'base';
    return 'metric';
}
function formatPressure(pressureHpa,unitSystem) {
    if (!pressureHpa&&pressureHpa!==0) return 'N/A';
    if (unitSystem==='imperial') {
        return `${(pressureHpa*HPA_TO_INHG).toFixed(2)} inHg`;
    } return `${Math.round(pressureHpa)} hPa`;
}
function buildTempObject(mainData,unitSystem) {
    const temps={}; if (mainData) {
        temps['🔥']=`${mainData.temp_max} ${(unitSystem==='imperial'||unitSystem==='us'||unitSystem==='uk')?'°F':((unitSystem==='base')?'K':'°C')}`;
        temps['🌡️']=`${mainData.temp} ${(unitSystem==='imperial'||unitSystem==='us'||unitSystem==='uk')?'°F':((unitSystem==='base')?'K':'°C')}`;
        temps['❄️']=`${mainData.temp_min} ${(unitSystem==='imperial'||unitSystem==='us'||unitSystem==='uk')?'°F':((unitSystem==='base')?'K':'°C')}`;
    } return temps;
}
function buildExtraOpenWeatherMapObject(mainData,cloudsData,totalPrecipMm,unitSystem) {
    return {
        '🧪': this.formatPressure(mainData.pressure,unitSystem),
        '💧': unitSystem==='imperial'?`${(totalPrecipMm/MM_TO_INCHES).toFixed(2)} in`:`${totalPrecipMm.toFixed(1)} mm`,
        '☁️': cloudsData?.all!=null?`${cloudsData.all}%`:'N/A'
    };
}
function populateNestedWeatherTable(content) {
    const nestedTable=document.createElement('table');
    nestedTable.style.borderCollapse='collapse';
    nestedTable.style.width='100%';
    if (!notEmpty(content)) { return nestedTable; }
    for (idx in content) {
        const nestedRow=document.createElement('tr');
        const indexCell=document.createElement('td');
        indexCell.textContent=idx; indexCell.style.padding='4px';
        indexCell.style.textAlign='center';
        nestedRow.appendChild(indexCell);
	const dataCell=document.createElement('td');
        dataCell.textContent=content[idx];
        dataCell.style.padding='4px';
	dataCell.style.textAlign='center';
        nestedRow.appendChild(dataCell);
        nestedTable.appendChild(nestedRow);
    } return nestedTable;
}
async function populateWeatherTable() {
    if (requestMode.value!=='weather') return;
    const vocEntry=localizedVocWord();
    const tableElem=document.getElementById('weatherTable');
    const tableBody=document.getElementById('weatherData');
    tableElem.className='wrapper'; tableBody.innerHTML='';
    const existingTfoot=document.getElementById('weatherFoot');
    if (existingTfoot) { existingTfoot.remove(); }
    const locations=(profileLocations.value).split(', ').map(l=>l.trim());
    const count=locations.length; const isoCode=profileUnits.value;
    const unitSystem=getUnitSystem(isoCode); for (let i=0; i<count; i++) {
        const location=locations[i]; const row=tableBody.insertRow();
        try {
            const data=await getWeatherFromProxy(location);
            if (data&&data.main) {
                row.insertCell().textContent=data.name||location;
                const temps=buildTempObject(data.main,unitSystem);
                const nestedCell=row.insertCell();
                nestedCell.appendChild(populateNestedWeatherTable(temps));
                nestedCell.style.textAlign='center'; nestedCell.style.fontWeight='normal';
                const rainNow=data.rain?.['3h']??0; const snowNow=data.snow?.['3h']??0;
                const hourlyPrecipMm=(data.hourly?.[0]?.rain?.['3h']??0)+(data.hourly?.[0]?.snow?.['3h']??0);
                const totalPrecipMm=Math.max((rainNow+snowNow),hourlyPrecipMm);
                const detailsCellOWM=row.insertCell();
		const extraOWM=buildExtraOpenWeatherMapObject(
                    data.main,data.clouds,totalPrecipMm,unitSystem
                ); detailsCellOWM.appendChild(populateNestedWeatherTable(extraOWM));
                detailsCellOWM.style.textAlign='center';
                detailsCellOWM.style.fontWeight='normal';
            } else {
                console.warn(`No weather data returned for ${location}. Response:`,data);
                row.insertCell().textContent=location; const errorCell=row.insertCell(); 
                errorCell.colSpan=2; errorCell.textContent='Error fetching data';
            }
        } catch (error) {
            console.error(`Critical exception fetching weather for ${location}:`,error);
            while (row.cells.length>0) { row.deleteCell(0); }
            row.insertCell().textContent=location; const finalErrorCell=row.insertCell();
            finalErrorCell.colSpan=2; finalErrorCell.textContent='Connection failed';
        } await sleep(SLEEP_DELAY);
    } const tfoot=document.createElement('tfoot'); tfoot.id='weatherFoot';
    const footerRow=tfoot.insertRow(); const footerCell=footerRow.insertCell();
    footerCell.colSpan=3; footerCell.style.textAlign='center';
    footerCell.style.fontWeight='normal'; footerCell.style.padding='10px';
    footerCell.textContent=`${vocEntry} ${count}`; tableElem.appendChild(tfoot);
}
async function getWeatherFromProxy(location) {
    try {
        const response=await fetch('weather_proxy.php',{
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                location: location,
                units: profileUnits.value
            })
        }); if (!response.ok) {
            console.error(`HTTP error! status: ${response.status}`); return null;
        } const data=await response.json(); if (data&&data.error) {
            console.error('API Error:',data.error); return null;
        } return data;
    } catch (error) {
        console.error('Network or parsing error:',error); return null;
    }
}
async function fetchGitLabContent(projectUrl) {
    try {
	const urlObj=new URL(projectUrl);
	let pathParts=urlObj.pathname.replace(/\.git$/i,'').split('/').filter(Boolean);
	if (pathParts.length<2) throw new Error('Invalid GitLab URL');
	const projectName=pathParts.pop();
	const namespace=pathParts.join('/');
	const encodedPath=encodeURIComponent(`${namespace}/${projectName}`);
	const apiBase=`${urlObj.origin}/api/v4/projects/${encodedPath}`;
	const response=await fetch(apiBase,{
	    headers: {
		'Accept': 'application/json',
	    }
	}); if (!response.ok) {
	    const errorData=await response.json();
	    console.error(`GitLab API Error ${response.status}:`,errorData.message);
	    throw new Error(`API Error: ${response.status} - ${errorData.message}`);
	} const data=await response.json(); await sleep(500);
	return {
	    name: data.name, owner: data.namespace.full_path,
	    description: data.description, stars: data.star_count,
	    forks: data.forks_count, language: data.language,
	    visibility: data.visibility, lastActivity: data.last_activity_at
	};
    } catch (error) {
	console.error('Error fetching from GitLab:',error.message); return null;
    }
}
async function analyzeMultipleGitLabRepositories(repoUrls) {
    try {
	const allReposInfo=await Promise.all(
	    repoUrls.map(async(url)=>{
		const repoInfo=await fetchGitLabContent(url); if (repoInfo) {
		    return `Repository: ${repoInfo.name} Owner (Namespace): ${repoInfo.owner} Description: ${repoInfo.description||'No description'} Stars: ${repoInfo.stars} Forks: ${repoInfo.forks||0} Language: ${repoInfo.language||'Not specified'} Visibility: ${repoInfo.visibility} Last Activity: ${repoInfo.lastActivity}`;
		} return null;
	    })
	); const validRepos=allReposInfo.filter(info=>info!==null);
	return validRepos.join('\n\n---\n\n');
    } catch (error) {
	console.error('Error analyzing repositories batch:',error); return null;
    }
}
async function fetchGitHubContent(repoUrl) {
    try {
        const [owner,repo]=repoUrl.split('/').slice(-2);
        const response=await fetch(`https://api.github.com/repos/${owner}/${repo}`,{
            headers: { 'Accept': 'application/vnd.github.v3+json' }
        }); if (!response.ok) {
            throw new Error(`GitHub API Error: ${response.status}`);
        } const data=await response.json();
        return {
            name: data.name, owner: data.owner.login,
            description: data.description, stars: data.stargazers_count,
            forks: data.forks_count, language: data.language
        }; await sleep(500);
    } catch (error) {
        console.error('GitHub API Error: ',error); return null;
    }
}
async function analyzeMultipleGitHubRepositories(repoUrls) {
    try {
        const allReposInfo=await Promise.all(
            repoUrls.map(async(url)=>{
                const repoInfo=await fetchGitHubContent(url);
                if (repoInfo) {
                    return `Repository: ${repoInfo.name}
                    Owner: ${repoInfo.owner}
                    Description: ${repoInfo.description}
                    Stars: ${repoInfo.stars}
                    Forks: ${repoInfo.forks}
                    Language: ${repoInfo.language}`;
                } return null;
            })
        ); const validRepos=allReposInfo.filter(info=>info!==null);
        const combinedInfo=validRepos.join('\n\n---\n\n');
        return combinedInfo;
    } catch (error) {
        console.error('Error analyzing repositories: ',error);
        return null;
    }
}
function currentPlaying(playerObj) {
    const audioElement=(isObject(playerObj))?playerObj:document.getElementById(playerObj);
    return EE2EE.decode(profileMelody.value,profileSessionID.value,profileNumeric.value,profileSeparator.value);
}
function audioSourceURL(playerObj) {
    const audioElem=(isObject(playerObj))?playerObj:document.getElementById(playerObj);
    let audioUrl=''; if ((audioElem)&&(!isLocalhost())) {
        audioUrl=((audioElem.currentSrc!='')&&(!audioElem.paused))?audioElem.currentSrc:'';
    } else { audioUrl=''; } return audioUrl;
}
function environmentInfo() {
    return `Now Playing: ${currentPlaying(audioPlayer)}
Audio Source URL: ${audioSourceURL(audioPlayer)}
User Personal Title: ${localizedTitle(profileSessionID.value,'title')}`;
}
async function getBackgroundImageAsBase64() {
    try {
        const body=document.querySelector('body'); let result='';
        const backgroundImage=window.getComputedStyle(body).getPropertyValue('background-image');
        const urlMatch=backgroundImage.match(/^url\(["']?(.*?)["']?\)$/);
        if (!urlMatch) {
            console.warn('Background image not found or invalid.');
            return null;
        } const imgUrl=urlMatch[1]??''; if (imgUrl!='') {
	    const response=await fetch(imgUrl);
            if (!response.ok) {
                throw new Error(`Cannot load image: HTTP ${response.status}`);
            } const blob=await response.blob();
            const base64String=await convertBlobToBase64(blob);
            result=(profileBase64.value!=0)?base64String:imgUrl;
	} else { result=null; } return result;
    } catch (error) { return null; }
}
async function getAudioFromPlayerAsBase64(playerId='audioPlayer') {
    try {
        audioUrl=audioSourceURL(playerId);
	let result=''; if (audioUrl!='') {
	    const response=await fetch(audioUrl);
            if (!response.ok) {
                throw new Error(`Cannot load audio: HTTP ${response.status}`);
            } const blob=await response.blob();
            const base64String=await convertBlobToBase64(blob);
	    result=(profileBase64.value!=0)?base64String:audioUrl;
	} else {
	    result=null;
	} return result;
    } catch (error) {
        return null;
    }
}
function pickContextFiles() {
    let b=document.getElementById('contextFileBrowser');
    if (!b) {
        b=document.createElement('input');
        b.type='file'; b.id='contextFileBrowser';
        b.multiple=true; b.style.display='none';
        b.onchange=async function() {
            for (const f of this.files) {
                const isText=/^text\//.test(f.type)
                    ||/\.(txt|md|json|csv|log|xml|html?|css|js|ts|tsx|py|php|sh|yml|yaml|ini|sql)$/i.test(f.name);
                const isImage=/^image\//.test(f.type)||/\.(png|jpe?g|gif|webp)$/i.test(f.name);
                try {
                    if (isText) {
                        pendingAttachments.push({ kind:'text', name:f.name, blob:f, mime:f.type||'text/plain' });
                    } else if (isImage||/\.pdf$/i.test(f.name)) {
                        pendingAttachments.push({
                            kind: isImage?'image':'pdf', name:f.name, blob:f,
                            mime: f.type||(isImage?'image/jpeg':'application/pdf')
                        });
                    } else {
                        pendingAttachments.push({ kind:'unsupported', name:f.name, mime:f.type||'unknown' });
                    }
                } catch (error) { console.error(`[attachments] ${f.name}:`,error); }
            } this.value='';
        }; document.body.appendChild(b);
    } b.click();
} let pendingAttachments=[];
function takePendingAttachments(kinds) {
    if (!kinds) {
        const all=pendingAttachments; pendingAttachments=[]; return all;
    } const taken=[], left=[];
    pendingAttachments.forEach(a=>(kinds.includes(a.kind)?taken:left).push(a));
    pendingAttachments=left; return taken;
}
function drainPendingAttachments() { return takePendingAttachments(); }
function buildFilesContextBlock(attachments=[]) {
    let out='';
    (attachments??[]).filter(a=>a.kind==='text').forEach(a=>{
        out+=`\n\n--- Attached file: ${a.name} (${a.mime||'text'}) ---\n`;
    });
    (attachments??[]).filter(a=>a.kind==='image').forEach(a=>{
        out+=`\n--- Attached image: ${a.name} (${a.mime}) ---\n`;
    });
    (attachments??[]).filter(a=>a.kind==='pdf').forEach(a=>{
        out+=`\n--- Attached PDF: ${a.name} (${a.mime||'application/pdf'}) ---\n`;
    });
    const skipped=(attachments??[]).filter(a=>a.kind==='unsupported');
    if (skipped.length>0) {
        out+=`\n\n[Files that cannot be attached: ${skipped.map(a=>a.name).join(', ')}]`;
    } return out;
}
function attachFiles() {
    const browser=document.getElementById('contextFileBrowser');
    if (!browser||!browser.files||browser.files.length===0) return;
    renderAttachmentsPreview();
}
function convertBlobToBase64(blob) {
    return new Promise((resolve,reject)=>{
        const reader=new FileReader();
        reader.onload=()=>{
            const base64String=reader.result.split(',')[1];
            resolve(base64String);
        }; reader.onerror=()=>reject(reader.error);
        reader.readAsDataURL(blob);
    });
}
async function blobToBase64(blob) {
    return new Promise((resolve,reject)=>{
        const reader=new FileReader();
        reader.onload=()=>resolve(reader.result.split(',')[1]);
        reader.onerror=()=>reject(reader.error);
        reader.readAsDataURL(blob);
    });
}
function createUserMessage(input,options={}) {
    const content=[{ type: 'text', text: input }];
    if (notBlank(options.imgUrl)) {
        content.push({
            type: 'image_url',
            image_url: { url: options.imgUrl }
        });
    } if (notBlank(options.audioUrl)) {
        content.push({
            type: 'audio',
            audio_url: { url: options.audioUrl }
        });
    } (options.attachments??[]).forEach(att=>{
        if (att.kind==='image') {
            content.push({
                type: 'image',
                image: { blob: att.blob, filename: att.name, mime: att.mime }
            });
        } else if (att.kind==='pdf') {
            content.push({
                type: 'file',
                file: { blob: att.blob, filename: att.name, mime: att.mime }
            });
        } else if (att.kind==='text') {
            content.push({
                type: 'text_file',
                file: { blob: att.blob, filename: att.name, mime: att.mime }
            });
        }
    }); return { role: 'user', content };
}
async function buildMultipartRequest(payload) {
    const formData=new FormData(); let attIndex=0;
    payload.messages=payload.messages.map(m=>{
        if (!Array.isArray(m.content)) return m;
        return { ...m, content: m.content.map(part=>{
            const blob=part?.file?.blob??part?.image?.blob;
            if (!blob) return part;
            const key=`attachment_${attIndex++}`;
            formData.append(key,blob,part.file?.filename??part.image?.filename??'file');
            return {
                type: part.type,
                [part.type==='image'?'image':'file']: { attachment_ref: key, mime: (part.file??part.image).mime }
            };
        }) };
    });
    formData.append('payload',JSON.stringify(payload));
    return { method: 'POST', body: formData };
}
async function buildRequestContext(rawInput,withEnv=true,withMedia=true,contextBlock='') {
    const textAttachments=takePendingAttachments(['text']);
    let text=await enrichWithRepoCrawler(String(rawInput ?? '').trim());
    text=`${text}${contextBlock}${buildFilesContextBlock(textAttachments)}`;
    if (withEnv) { text=`${text}\n${environmentInfo()}`; }
    if (withMedia) {
        const userContext=await collectContextData();
        return { text, attachments: textAttachments,
	imgUrl: userContext.imgUrl, audioUrl: userContext.audioUrl };
    } return { text, attachments: textAttachments, imgUrl: '', audioUrl: '' };
}
async function collectContextData() {
    try {
        const context={ imgUrl: '', audioUrl: '' };
        const imageBase64=await getBackgroundImageAsBase64();
        if (imageBase64) {
	    context.imgUrl=(profileBase64.value!=0)?`data:image/png;base64,${imageBase64}`:imageBase64;
	} const audioBase64=await getAudioFromPlayerAsBase64();
        if (audioBase64) {
	    context.audioUrl=(profileBase64.value!=0)?`data:audio/ogg;base64,${audioBase64}`:audioBase64;
	} return context;
    } catch (error) {
        console.error('Error in collectContextData:',error);
        return { imgUrl: '', audioUrl: '' };
    }
}
function loadEmbeddingStore() {
    try {
        const raw=(authstate())
            ?jsonarr(loadFile(profileSessionID.value+'_files/embeddings.json'))
            :[];
        return Array.isArray(raw)?raw:[];
    } catch (error) {
        console.warn('embeddings store is unreadable, treating as empty:',error);
        return [];
    }
}
function saveEmbeddingStore(store) {
    if (!Array.isArray(store)) {
        console.warn('saveEmbeddingStore: expected an array, got', typeof store);
        return;
    } if (!authstate()) { return; }
    try {
        set(profileSessionID.value+'_files/embeddings.json',
encodeURIComponent(JSON.stringify(store)),'rw');
    } catch (error) {
        console.error('failed to save embeddings index:',error);
    }
}
function normalizeInputText(text) {
    if (typeof text!=='string') return text;
    return text.replace(/[ \t]{2,}/g,'\n');
}
function isEmbeddingsEndpoint(endpoint) {
    return String(endpoint||'').toLowerCase().indexOf('embeddings')!==-1;
}
function chunkText(text,chunkSize=500,overlap=100) {
    if (!text) return [];
    if (text.length<=chunkSize) return [text];
    const out=[];
    for (let i=0; i<text.length; i+=(chunkSize-overlap)) {
        out.push(text.slice(i,i+chunkSize));
    } return out;
}
function buildEmbeddingsOptions(aiOptions) {
    let items=aiOptions.input??aiOptions.messages??'';
    if (Array.isArray(items)) {
        items=items.map(m=>(typeof m==='string')?m:JSON.stringify(m));
    } else if (typeof items!=='string') {
        items=String(items??'');
    } const options={
        endpoint: aiOptions.endpoint,
        model: aiOptions.model,
        input: items,
        input_type: aiOptions.input_type??'document',
    }; if (aiOptions.dimensions) options.dimensions=aiOptions.dimensions;
    if (aiOptions.encoding_format) options.encoding_format=aiOptions.encoding_format;
    return options;
}
function embeddingsToMarkdown(texts,vectors,model) {
    const lines=[];
    lines.push(`**Embeddings via \`${model}\`**`);
    lines.push(`**Count:** ${vectors.length}`);
    vectors.forEach((vec,i)=>{
        const preview=(texts[i]||'').replace(/\s+/g,' ').slice(0,120);
        lines.push('');
        lines.push(`**Chunk ${i+1}/${vectors.length}** (dim ${Array.isArray(vec)?vec.length:0}): ${preview}${preview.length>=120?'…':''}`);
        lines.push('```json');
        lines.push(JSON.stringify(vec));
        lines.push('```');
    }); return lines.join('\n');
}
function isRerankEndpoint(endpoint) {
    return String(endpoint||'').toLowerCase().indexOf('rerank')!==-1;
}
function buildRerankOptions(aiOptions) {
    const docs=(aiOptions.documents??[]).map(d=>(typeof d==='string')
	?d:(d?.text??String(d)));
    const query=String(aiOptions.query??'').trim()||'.';
    const options={
        endpoint: aiOptions.endpoint,
        model: aiOptions.model,
        query: query, documents: docs,
        return_documents: aiOptions.return_documents??false
    }; if (aiOptions.top_n) options.top_n=aiOptions.top_n; return options;
}
function rerankToMarkdown(query,docs,results,model) {
    const lines=[]; lines.push(`**Rerank via \`${model}\`**`);
    lines.push(`**Query:** ${query}`);
    lines.push(`**Candidates:** ${docs.length}`);
    lines.push(''); lines.push('| Rank | Score | Document |');
    lines.push('|---|---|---|'); results.forEach((r,i)=>{
        const doc=(r.document??docs[r.index]??'')
            .replace(/\|/g,'\\|').replace(/\s+/g,' ').slice(0,120);
        lines.push(`| ${i+1} | ${(r.score??0).toFixed(4)} | ${doc}${doc.length>=120?'…':''} |`);
    }); return lines.join('\n');
}
function isDecisionEndpoint(endpoint) {
    return String(endpoint||'').toLowerCase().includes('decision');
}
function splitDecisionInput(text) {
    return String(text??'')
        .replace(/\r\n?|[\u2028\u2029\u0085\f\v]/g,'\n')
        .replace(/[ \t]{2,}/g,'\n')
        .split('\n').map(line=>line.trim())
        .filter(line=>line!=='');
}
function isModelsEndpoint(endpoint) {
    return String(endpoint||'').toLowerCase().indexOf('models')!==-1;
}
async function listGatewayModels() {
    try {
        const response=await fetch('models_proxy.php',{
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({})
        }); if (!response.ok) {
            console.error(`HTTP error! status: ${response.status}`); return null;
        } const data=await response.json();
        const models=(data?.data??data?.models??[]).map(m=>({
            id: m.id??m.name??'',
            owner: m.owned_by??m.publisher??'',
            created: m.created??m.created_at??null,
        })).filter(m=>m.id!=='');
        return models;
    } catch (error) {
        console.error('Network or parsing error:',error); return null;
    }
}
function modelsToMarkdown(models,filter='') {
    if (!Array.isArray(models)||models.length===0) {
        return '**Models:** list is empty or gateway is unreachable.';
    } const q=String(filter??'').toLowerCase();
    const shown=models.filter(m=>{
        const label=m.owner?`${m.owner}/${m.id}`:String(m.id||'');
        return String(label).toLowerCase().includes(q);
    }); shown.sort((a,b)=>(b.created??0)-(a.created??0));
    const lines=[];
    lines.push(`**Available models via \`${(profileEndpoint.value).trim()}\`** (${shown.length}/${models.length})`);
    lines.push(''); lines.push('| Model | Created |');
    lines.push('|---|---|'); shown.forEach(m=>{
        const label=escapeHtml(m.owner?`${m.owner}/${m.id}`:String(m.id||''));
        const created=(m.created===null||m.created===undefined||isNaN(Number(m.created)))
?'N/A':new Date(Number(m.created)*1000).toISOString().slice(0,10);
        lines.push(`| <a href="javascript:void(0)" onclick='clip("${label}")'>${label}</a> | ${created} |`);
    }); return lines.join('\n');
}
function isModerationsEndpoint(endpoint) {
    return String(endpoint||'').toLowerCase().indexOf('moderation')!==-1;
}
function moderationsToMarkdown(verdict) {
    const flagged=verdict?.flagged===true;
    const cats=Object.entries(verdict?.categories??{})
        .filter(([,v])=>v).map(([k])=>k).join(', ')||'none';
    const scores=Object.entries(verdict?.category_scores??{})
        .sort((a,b)=>b[1]-a[1]).slice(0,3)
        .map(([k,v])=>`${k}: ${Number(v).toFixed(3)}`).join(' | ');
    return `**Flagged:** ${flagged?'yes':'no'}\n**Categories:** ${cats}\n**Top scores:** ${scores||'N/A'}`;
}
async function callAI(aiOptions,maxRetries=3) {
    let retries=0; const rerankMode=isRerankEndpoint(aiOptions.endpoint)
	&&Array.isArray(aiOptions.documents);
    const decisionMode=isDecisionEndpoint(aiOptions.endpoint);
    const moderationMode=isModerationsEndpoint(aiOptions.endpoint);
    const embeddingMode=!rerankMode&&!decisionMode&&!moderationMode
        &&(aiOptions.input!==undefined||isEmbeddingsEndpoint(aiOptions.endpoint));
    const proxy=rerankMode?'rerank_proxy.php':(moderationMode?'moderations_proxy.php'
        :(embeddingMode?'embeddings_proxy.php':(decisionMode?'decisions_proxy.php'
	:'artificial_intelligence.php')));
    while (retries<maxRetries) {
        try {
            let payload; if (rerankMode) {
                payload=buildRerankOptions(aiOptions);
            } else if (moderationMode) {
                let modInput=aiOptions.input;
                if (modInput===undefined&&Array.isArray(aiOptions.messages)) {
                    modInput=aiOptions.messages.map(m=>{
                        const c=m.content; return (typeof c==='string')?c
                        :(Array.isArray(c)?c.filter(p=>p.type==='text').map(p=>
			    p.text??''
			).join('\n'):'');
                    }).filter(t=>t!=='').join('\n');
                } const parts=[]; if (String(modInput??'').trim()!=='') {
                    parts.push({ type: 'text', text: modInput });
                } if (aiOptions.imgUrl) {
                    parts.push({ type: 'image_url', image_url: { url: aiOptions.imgUrl } });
                } if (aiOptions.audioUrl) {
                    parts.push({ type: 'audio_url', audio_url: { url: aiOptions.audioUrl } });
                } if (parts.length===0) {
                    console.warn('[MODERATIONS] empty request, returning neutral verdict');
                    return { flagged:false, categories:{}, category_scores:{} };
                } payload={
    		    endpoint: aiOptions.endpoint,
    		    model: String(aiOptions.model??'').replace(/^[^/]+\//,'')
    		    ||'omni-moderation-latest',
    		    input: parts
		};
            } else if (embeddingMode) {
                const rawItems=aiOptions.input??aiOptions.messages??'';
                const isEmpty=Array.isArray(rawItems)?rawItems.length===0
                    :String(rawItems??'').trim()==='';
                if (isEmpty) {
                    console.warn('[EMBEDDINGS] empty input, returning empty vectors');
                    return [];
                } payload={
                    ...buildEmbeddingsOptions(aiOptions),
                    endpoint: aiOptions.endpoint,
                    query: (aiOptions.query??'').trim()||'.'
                };
            } else if (decisionMode) {
                payload={
    		    endpoint: aiOptions.endpoint,
    		    model: aiOptions.model,
    		    input: aiOptions.input??'',
    		    options: aiOptions.options??[],
    		    image_url: aiOptions.imgUrl||undefined,
    		    audio_url: aiOptions.audioUrl||undefined
		};
            } else {
                payload={ ...aiOptions, endpoint: aiOptions.endpoint };
            } const hasBlobs=Array.isArray(payload?.messages)&&payload.messages.some(m=>
                Array.isArray(m.content)&&m.content.some(p=>p?.file?.blob||p?.image?.blob));
            const requestInit=hasBlobs?await buildMultipartRequest(payload)
                :{ method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(payload) };
            const response=await fetch(proxy,requestInit);
            if (!response.ok) {
                if (response.status===429&&retries<maxRetries-1) {
                    retries++;
		    const retryAfter=parseInt(response.headers.get('Retry-After'))
		    ||1000*retries; await sleep(retryAfter); continue;
                } const text=await response.text();
                throw new Error(`API Error ${response.status}: ${text.slice(0,300)}`);
            } const data=await response.json();
            if (data&&data.error) {
                console.error('API Error:',data.error); return null;
            } if (rerankMode) {
                return (data.results??[]).map(r=>({
		    index: r.index, score: r.score, document: r.document
		}));
            } if (moderationMode) {
                const first=(data.results??[])[0]??{};
                return {
                    flagged: first.flagged===true,
                    categories: first.categories??{},
                    category_scores: first.category_scores??{}
                };
            } if (embeddingMode) {
                const vectors=data.embeddings??[]; const input=aiOptions.input??[];
                return (typeof input==='string'&&vectors.length===1)?vectors:vectors;
            } if (decisionMode) {
                return data.markdown??data.decision??data.state
                ??(data.raw?(data.raw.decision??data.raw.state)
		:(data.text??JSON.stringify(data)));
            } return data.reply??'';
        } catch (error) {
            if (String(error.message??'').startsWith('API Error')||retries>=maxRetries-1) {
                throw error;
            } await sleep(2000); retries++;
        }
    } throw new Error('Max retries exceeded');
}
async function AI(input) {
    const endpoint=buildEndpoint(); const model=(profileModel.value).trim();
    const normalized=normalizeInputText(String(input??'')).trim();
    const envInfo=environmentInfo(); try {
        if (isModelsEndpoint(endpoint)) {
            return modelsToMarkdown(await listGatewayModels(),String(normalized??'').trim());
        } if (isRerankEndpoint(endpoint)) {
            const lines=normalized.split('\n').map(l=>l.trim()).filter(l=>l!=='');
            let query, docs; if (normalized.startsWith('search: ')) {
                query=normalized.slice(8).trim(); const store=loadEmbeddingStore();
                if (store.length===0) {
                    return '**Semantic search:** index is empty. Index it first with an embeddings endpoint.';
                } docs=store.slice(0,100).map(d=>d.text??'');
            } else if (lines.length>=2) {
                query=lines[0]; docs=lines.slice(1);
            } else {
                const store=loadEmbeddingStore(); if (store.length===0) {
                    return '**Rerank:** index is empty. First line = query, the rest = documents.';
                } query=normalized.trim(); docs=store.slice(0,50).map(d=>d.text??'');
            } return await RERANK(query,docs);
        } if (isEmbeddingsEndpoint(endpoint)) {
            const ctx=await buildRequestContext(normalized,false,false);
            if ((ctx.text??'').trim()==='') {
                console.warn('[EMBEDDINGS] empty input skipped');
                return '**Embeddings:** input is empty, nothing to embed.';
            } const texts=chunkText(ctx.text); const vectors=await callAI({
                endpoint: endpoint, model: model, input: texts, input_type: 'document',
            }); if (Array.isArray(vectors)) {
                const store=loadEmbeddingStore(); const stamp=new Date().toISOString();
                vectors.forEach((vec,i)=>{
                    store.push({ text: texts[i]??'', embedding: vec, indexedAt: stamp });
                }); saveEmbeddingStore(store);
            } return embeddingsToMarkdown(texts,vectors,model);
        } if (isDecisionEndpoint(endpoint)) {
            const parts=splitDecisionInput(normalized);
            if (parts.length===0) {
                console.warn('[DECISIONS] empty request skipped');
                return '**Decisions:** nothing to decide (input and options are empty).';
            } const ctx=await buildRequestContext((parts[0]??''),false,true);
	    const options=parts.slice(1); return await callAI({
    		endpoint: endpoint, model: model,
    		input: ctx.text, options: options,
    		imgUrl: ctx.imgUrl, audioUrl: ctx.audioUrl
	    });
        } if (isModerationsEndpoint(endpoint)) {
            try {
                const withContext=(profileContext.value!=0);
                const ctx=await buildRequestContext(normalized,false,withContext);
                const hasMedia=notBlank(ctx.imgUrl)||notBlank(ctx.audioUrl);
                if ((ctx.text??'').trim()===''&&!hasMedia) {
                    console.warn('[MODERATIONS] empty request skipped');
                    return '**Moderations:** nothing to moderate (input, image and audio are empty).';
                } const verdict=await callAI({
                    endpoint: endpoint, model: model,
                    input: ctx.text, imgUrl: ctx.imgUrl, audioUrl: ctx.audioUrl
                }); return moderationsToMarkdown(verdict);
            } catch (error) {
                console.error('[MODERATIONS]',error.message);
                return `**Moderations:** request failed - ${error.message}`;
            }
        } let historyArr=(authstate())?jsonarr(loadFile(profileSessionID.value+'_files/artificial_intelligence.json')):[];
        let contextBlock='';
        const withContext=(profileContext.value!=0);
        if (withContext&&loadEmbeddingStore().length>0) {
            try {
                const found=await SEMANTIC_SEARCH(normalized);
                if (typeof found==='string'&&found!=='') {
                    contextBlock=`\n\nRelevant context from your index:\n${found}`;
                }
            } catch (error) { console.warn('semantic retrieval skipped:',error); }
        } const ctx=await buildRequestContext(normalized,false,withContext,contextBlock);
        const enrichedInput=ctx.text;
        try {
            const indexed=await INDEX_TEXT(enrichedInput,true);
            console.log('[AI] auto-indexed:',indexed??0,'chunks');
        } catch (error) { console.warn('auto-indexing skipped:',error); }
        const finalText=withContext?`${enrichedInput}\n${environmentInfo()}`:enrichedInput;
        const userContent=createUserMessage(
            finalText,withContext
                ?{ imgUrl: ctx.imgUrl, audioUrl: ctx.audioUrl, attachments: drainPendingAttachments() }
                :{ attachments: drainPendingAttachments() }
        ); historyArr.push(userContent);
        const aiOptions={ endpoint: endpoint, model: model, messages: historyArr };
        let reply; try {
            reply=await callAI(aiOptions);
        } catch (error) {
            if (String(error?.message??'').includes('image input')) {
                console.warn('Model does not support image input, retrying without attachments');
                historyArr[historyArr.length-1]=createUserMessage(
                    withContext?`${enrichedInput}\n${environmentInfo()}`:enrichedInput, {}
                );
                reply=await callAI(aiOptions);
            } else { throw error; }
        } historyArr.push({ role: 'assistant', content: escapeHtml(reply) });
        if (authstate()) {
            set(profileSessionID.value+'_files/artificial_intelligence.json',
                encodeURIComponent(JSON.stringify(historyArr)),'rw');
        } return reply;
    } catch (error) { console.error('AI() failed:',error.message); return normalized; }
}
function buildEndpoint() {
    const version=(profileEndpointVersion?.value??'').trim().replace(/\/+$/,'');
    const endpoint=(profileEndpoint.value??'').trim().replace(/^\/+/,'');
    return version?`${version}/${endpoint}`:endpoint;
}
async function enrichWithRepoCrawler(text) {
    let out=String(text??''); if (out.includes('https://github.com/')) {
        const repoUrls=out.match(/https:\/\/github\.com\/[^\s,.<>;"']+/g)||[];
        if (repoUrls.length>0) {
            out=`${out}\n${await analyzeMultipleGitHubRepositories(repoUrls)}`;
        }
    } else if (out.includes('https://gitlab.com/')) {
        const repoUrls=out.match(/https:\/\/gitlab\.com\/[^\s,.<>;"']+/g)||[];
        if (repoUrls.length>0) {
            out=`${out}\n${await analyzeMultipleGitLabRepositories(repoUrls)}`;
        }
    } return out;
}
function cosineSimilarity(a,b) {
    if (!Array.isArray(a)||!Array.isArray(b)||a.length!==b.length||a.length===0) return 0;
    let dot=0,normA=0,normB=0; for (let i=0; i<a.length; i++) {
        dot+=a[i]*b[i]; normA+=a[i]*a[i]; normB+=b[i]*b[i];
    } return (normA>0&&normB>0)?dot/Math.sqrt(normA*normB):0;
}
async function INDEX_TEXT(text,alreadyEnriched=false) {
    const endpoint=buildEndpoint(); const model=(profileModel.value).trim();
    let textToEmbed=text; if (!alreadyEnriched) {
        textToEmbed=await enrichWithRepoCrawler(text);
    } if (String(textToEmbed??'').trim()==='') {
        console.warn('[INDEX_TEXT] empty input skipped'); return 0;
    } const texts=chunkText(textToEmbed);
    const vectors=await callAI({
        endpoint: endpoint.trim(), model: model,
        input: texts, input_type: 'document',
    }); if (!Array.isArray(vectors)) { return null; }
    const store=loadEmbeddingStore(); const stamp=new Date().toISOString();
    vectors.forEach((vec,i)=>{
        store.push({ text: texts[i]??'', embedding: vec, indexedAt: stamp });
    }); saveEmbeddingStore(store); return texts.length;
}
function searchResultsToMarkdown(query,store,scored,model,rerankResults) {
    const lines=[]; lines.push(`**Semantic search via \`${model}\`**`);
    lines.push(`**Query:** ${query}`);
    lines.push(`**Indexed documents:** ${store.length}`);
    lines.push(''); if (rerankResults) {
        return rerankToMarkdown(query,scored.map(s=>store[s.index]?.text??''),rerankResults,model);
    } lines.push('| Rank | Similarity | Document |');
    lines.push('|---|---|---|');
    scored.forEach((s,i)=>{
        const doc=(store[s.index]?.text??'').replace(/\|/g,'\\|').replace(/\s+/g,' ').slice(0,120);
        lines.push(`| ${i+1} | ${s.score.toFixed(4)} | ${doc}${doc.length>=120?'…':''} |`);
    }); return lines.join('\n');
}
async function RERANK(query,documents) {
    const endpoint=buildEndpoint(); const model=(profileModel.value).trim();
    console.log('[RERANK] -> rerank_proxy.php:',{
        endpoint: endpoint, model: model, docs: documents.length, query: query.slice(0,80),
    }); const results=await callAI({
        endpoint: endpoint, model: model, query: query,
        documents: documents, top_n: documents.length,
    }); if (!Array.isArray(results)||results.length===0) {
        throw new Error(`rerank failed: proxy returned ${results===null?'error':'empty results'}`);
    } return rerankToMarkdown(query,documents,results,model);
}
async function SEMANTIC_SEARCH(query) {
    const endpoint=buildEndpoint(); const model=(profileModel.value).trim();
    const store=loadEmbeddingStore();
    console.log('[SEMANTIC_SEARCH] store size: ',store.length);
    if (store.length===0) {
        return `**Semantic search:** index is empty. Run \`index: ...\` first.`;
    } const queryVector=await callAI({
        endpoint: endpoint, model: model,
        input: query, input_type: 'query',
    }); if (!Array.isArray(queryVector)) {
        console.warn('[SEMANTIC_SEARCH] query embedding failed:',queryVector);
        return null;
    } const dims=[...new Set(store.map(d=>(d.embedding??[]).length))];
    console.log('[SEMANTIC_SEARCH] query dim:',queryVector.length,'| stored dims:',dims.join(', '));
    const scoredAll=store
        .map((doc,i)=>({ index: i, score: cosineSimilarity(queryVector,doc.embedding??[]) }));
    const mismatched=scoredAll.filter(s=>s.score===0).length;
    if (mismatched>0) {
        console.warn('[SEMANTIC_SEARCH]',mismatched,'of',store.length,
            'entries have zero similarity (dimension mismatch or empty vector?)');
    } let scored=scoredAll.filter(s=>s.score>0).sort((a,b)=>b.score-a.score);
    const topK=Math.max(1,Math.min(10,store.length));
    scored=scored.slice(0,topK); if (scored.length===0) {
        return `**Semantic search:** no matches in ${store.length} indexed documents.`;
    } try {
        const candidates=scored.map(s=>store[s.index]?.text??'');
        return await RERANK(query,candidates);
    } catch (error) {
        console.warn('[SEMANTIC_SEARCH] rerank stage failed, falling back to cosine ranking:',error);
    } return searchResultsToMarkdown(query,store,scored,model,null);
} window.AI=AI; window.RERANK=RERANK; window.SEMANTIC_SEARCH=SEMANTIC_SEARCH;
