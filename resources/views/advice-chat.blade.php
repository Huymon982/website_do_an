<style>
#home #entryChoices[hidden],#home #adviceChoices[hidden],#chamChat [hidden]{display:none!important}
#exitAdvice{margin:8px 0 14px;font-weight:700;color:#283897}
#chamChat{width:min(900px,96vw);height:min(780px,92dvh);border:1px solid #d8dffb;border-radius:26px;padding:0;background:#f8faff;color:#132570;box-shadow:0 24px 100px #0e1b5340}
#chamChat[open]{display:flex;flex-direction:column}
#chamChat::backdrop{background:#101e5266;backdrop-filter:blur(6px)}
#chamChat header,#chamChat form{display:flex;align-items:center;gap:10px;padding:16px;background:white}
#chamChat header{border-bottom:1px solid #e4e9ff}
#chamChat header strong{flex:1;font-size:17px}
#chamChat button{border:0;border-radius:24px;background:#eaf0ff;color:#294196;font:inherit;padding:11px 15px;cursor:pointer}
#chamChat button:disabled{opacity:.55;cursor:wait}
#chamChat button:hover{filter:brightness(.95)}
#chatLog{flex:1;overflow:auto;padding:20px 6%;font-size:15px;line-height:1.65}
#chatLog article{width:fit-content;max-width:88%;white-space:pre-wrap;overflow-wrap:anywhere;margin:14px 0;padding:12px 18px;background:white;border:1px solid #e1e8fb;border-radius:5px 20px 20px}
#chatLog .mine{margin-left:auto;background:#e8e4ff;border-radius:20px 5px 20px 20px}
#chatWelcome{text-align:center;margin:9% auto 0;max-width:540px}
#chatWelcome h2{font-size:clamp(21px,3vw,30px);line-height:1.3}
#chatWelcome button{margin:5px}
#chamChat form{margin:0 4% 20px;border:1px solid #c9d6ff;border-radius:25px;padding:10px;box-shadow:0 5px 16px #354add10}
#chatInput{background:none;flex:1;min-width:0;font:inherit;font-size:15px;line-height:1.4;color:#1e3174;border:0;resize:none;padding:6px}
#chamChat #chatSend,#chamChat #chatMic[aria-pressed=true]{background:#674ce9;color:white}
#chatStatus{padding:8px 5%;font-size:13px;color:#485497}
@media(max-width:560px){#chamChat button{padding:10px;font-size:12px}#chamChat header strong{font-size:14px}#chamChat form{gap:3px;margin:0 2% 14px}}
</style>
<dialog id="chamChat" aria-labelledby="chatTitle">
<header><strong id="chatTitle">✦ Chạm AI</strong><button id="chatReset">Chat mới</button><button id="chatClose" aria-label="Đóng tư vấn">✕</button></header>
<div id="chatLog" role="log" aria-live="polite">
 <div id="chatWelcome">
  <h2>Bạn muốn khám phá điều gì?</h2>
  <p>Hỏi Chạm về năng lực, kỹ năng hoặc nghề nghiệp. Bạn có thể hỏi tiếp dựa trên câu trả lời trước.</p>
  <button>Tôi nên bắt đầu tìm điểm mạnh của mình từ đâu?</button>
  <button>Tôi thích sáng tạo, có những nghề nào phù hợp?</button>
  <button>Làm sao để tự tin hơn khi thuyết trình?</button>
 </div>
</div>
<div id="chatStatus" role="status"></div>
<form id="chatForm">
 <button type="button" id="chatMic" aria-pressed="false" aria-label="Bật micro">🎙 Nói</button>
 <textarea id="chatInput" rows="2" maxlength="1500" placeholder="Nhắn cho Chạm AI…" aria-label="Câu hỏi"></textarea>
 <button id="chatSend">Gửi ↑</button>
</form>
</dialog>
<script>
(()=>{
 const el=id=>document.getElementById(id);
 const dialog=el('chamChat'),log=el('chatLog'),welcome=el('chatWelcome'),input=el('chatInput');
 const mic=el('chatMic'),send=el('chatSend'),status=el('chatStatus');
 const Recognition=window.SpeechRecognition||window.webkitSpeechRecognition;
 let history=[],listener=null,request=null,voice=false;
 function bubble(role,content){
    welcome.hidden=true;
    const row=document.createElement('article');
    if(role==='user')row.className='mine';
    row.textContent=content;
    log.append(row);
    log.scrollTop=log.scrollHeight;
    return row;
 }
 function stopMic(){
    const old=listener;listener=null;
    old?.abort();
    mic.textContent='🎙 Nói';
    mic.setAttribute('aria-pressed','false');
 }
 function cancel(){
    stopMic();window.speechSynthesis?.cancel();
    request?.abort();request=null;
    send.disabled=mic.disabled=false;
    status.textContent='';
 }
 function read(text){
    if(!window.speechSynthesis){status.textContent='Trình duyệt chưa hỗ trợ đọc. Bạn có thể xem câu trả lời bên trên.';return}
    const speech=new SpeechSynthesisUtterance(text);
    speech.lang='vi-VN';
    const vietnamese=speechSynthesis.getVoices().find(v=>v.lang.startsWith('vi'));
    if(vietnamese)speech.voice=vietnamese;
    speech.onerror=e=>{if(!['canceled','interrupted'].includes(e.error))status.textContent='Không đọc được giọng Việt trên thiết bị này.'};
    speechSynthesis.speak(speech);
 }
 async function ask(){
    const message=input.value.trim();
    if(!message||request)return;
    stopMic();window.speechSynthesis?.cancel();
    const row=bubble('user',message);
    input.value='';
    const current=new AbortController();request=current;
    send.disabled=mic.disabled=true;
    status.textContent='Chạm đang trả lời…';
    try{
       const response=await fetch(@json(route('student.advice')),{
         method:'POST',signal:current.signal,
         headers:{'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN':csrfToken},
         body:JSON.stringify({message,history,mode:voice?'voice':'text'})
       });
       const data=await response.json();
       if(current!==request)return;
       if(!response.ok||!data.reply)throw new Error(response.status===429?'Bạn gửi hơi nhanh. Hãy đợi một phút.':response.status===503?data.message:'Không gửi được câu hỏi. Hãy thử lại.');
       history.push({role:'user',content:message},{role:'assistant',content:data.reply.slice(0,1500)});
       history=history.slice(-6);
       bubble('assistant',data.reply);
       status.textContent='';
       if(voice)read(data.reply);
    }catch(error){
       row.remove();
       if(current!==request)return;
       input.value=message;
       status.textContent=error.name==='Error'?error.message:'Không thể kết nối. Hãy gửi lại câu hỏi.';
    }finally{
       if(current===request){request=null;send.disabled=mic.disabled=false;input.focus()}
    }
 }
 function listen(){
    if(listener){stopMic();status.textContent='';return}
    if(request)return;
    if(!Recognition){status.textContent='Trình duyệt không hỗ trợ nhận giọng nói. Bạn có thể nhập tin nhắn hoặc dùng Chrome.';input.focus();return}
    voice=true;window.speechSynthesis?.cancel();
    const rec=new Recognition();listener=rec;rec.lang='vi-VN';
    mic.setAttribute('aria-pressed','true');mic.textContent='Dừng';
    status.textContent='Đang nghe… Nói xong, câu hỏi sẽ được gửi tự động.';
    rec.onresult=e=>{
       if(listener!==rec)return;
       input.value=e.results[0][0].transcript.slice(0,1500);ask();
    };
    rec.onerror=e=>{
       if(listener!==rec)return;
       status.textContent=e.error==='not-allowed'?'Chưa có quyền dùng micro. Hãy cho phép hoặc nhập tin nhắn.':'Chưa nghe rõ. Bấm Nói để thử lại.';
       stopMic();
    };
    rec.onend=()=>{if(listener===rec){stopMic();status.textContent='Bấm Nói để thử lại.'}};
    try{rec.start()}catch{stopMic();status.textContent='Không thể bật micro. Hãy nhập tin nhắn.'}
 }
 mic.onclick=listen;
 el('chatForm').onsubmit=e=>{e.preventDefault();ask()};
 input.onkeydown=e=>{if(e.key==='Enter'&&!e.shiftKey&&!e.isComposing){e.preventDefault();ask()}};
 input.oninput=()=>{voice=false;stopMic();window.speechSynthesis?.cancel()};
 welcome.querySelectorAll('button').forEach(b=>b.onclick=()=>{input.value=b.textContent;ask()});
 el('chatReset').onclick=()=>{cancel();history=[];log.replaceChildren(welcome);welcome.hidden=false;input.value='';input.focus()};
 el('chatClose').onclick=()=>dialog.close();
 dialog.onclose=cancel;
 window.openAdviceChat=mode=>{
    voice=mode==='voice';dialog.showModal();
    if(voice)listen();else input.focus();
 };
})();
</script>