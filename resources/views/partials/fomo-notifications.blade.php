{{-- Simulated activity popups (invest/withdraw) for social proof. Not tied to real user data. --}}
<div id="fomoToast" class="fomo-toast" role="status" aria-live="polite"></div>

<style>
.fomo-toast{
    position:fixed;right:10px;top:80px;z-index:250;
    max-width:170px;display:flex;align-items:center;gap:7px;
    padding:8px 9px;border-radius:11px;
    background:rgba(15,15,30,.94);border:1px solid rgba(255,255,255,.1);
    backdrop-filter:blur(16px) saturate(1.6);
    box-shadow:0 10px 26px rgba(0,0,0,.4);
    opacity:0;transform:translateY(-10px);
    transition:opacity .35s ease,transform .35s ease;
    pointer-events:none;
}
.fomo-toast.show{opacity:1;transform:translateY(0);pointer-events:auto}
.fomo-toast-icon{width:24px;height:24px;border-radius:7px;flex-shrink:0;display:flex;align-items:center;justify-content:center;font-size:12px}
.fomo-toast-icon.invest{background:rgba(34,197,94,.15)}
.fomo-toast-icon.withdraw{background:rgba(245,158,11,.15)}
.fomo-toast-text{font-size:10px;color:#fff;line-height:1.3}
.fomo-toast-text b{font-weight:800}
.fomo-toast-time{font-size:8.5px;color:rgba(255,255,255,.4);margin-top:1px}
.fomo-toast-close{margin-left:auto;background:none;border:none;color:rgba(255,255,255,.4);cursor:pointer;padding:1px;flex-shrink:0;line-height:1;font-size:11px}
.fomo-toast-close:hover{color:rgba(255,255,255,.7)}

@media(min-width:1024px){
    .fomo-toast{top:70px;right:20px}
}
</style>

<script>
(function(){
    var toast = document.getElementById('fomoToast');
    if(!toast) return;

    var names = ['Carlos','Juan','Miguel','Luis','Fernando','Alejandro','Diego','Ricardo','Eduardo','Jorge','Roberto','Pedro','Maria','Guadalupe','Sofia','Valentina','Camila','Ana','Elena','Rosa','Gabriela','Daniela','Isabella','Mariana'];
    var actions = [
        { type:'invest',   icon:'💰', verb:'invested' },
        { type:'withdraw', icon:'💸', verb:'withdrew'  }
    ];
    var amounts = [50,80,100,150,200,250,300,400,500,650,800,1000,1500,2000];

    function pick(arr){ return arr[Math.floor(Math.random()*arr.length)]; }
    function timeAgo(){
        var mins = Math.floor(Math.random()*28)+1;
        return mins===1 ? '1 minute ago' : mins+' minutes ago';
    }

    var dismissed = false;
    var hideTimer = null;

    window.__fomoDismiss = function(){
        dismissed = true;
        toast.classList.remove('show');
        if(hideTimer) clearTimeout(hideTimer);
    };

    function showOne(){
        if(dismissed) return;
        var action = pick(actions);
        var amount = pick(amounts).toLocaleString();

        toast.innerHTML =
            '<div class="fomo-toast-icon '+action.type+'">'+action.icon+'</div>'+
            '<div style="flex:1;min-width:0">'+
                '<div class="fomo-toast-text"><b>'+pick(names)+'</b> '+action.verb+' <b>$'+amount+'</b></div>'+
                '<div class="fomo-toast-time">'+timeAgo()+'</div>'+
            '</div>'+
            '<button type="button" class="fomo-toast-close" aria-label="Dismiss" onclick="window.__fomoDismiss()">&times;</button>';

        toast.classList.add('show');
        hideTimer = setTimeout(function(){ toast.classList.remove('show'); }, 5500);
    }

    function loop(){
        if(dismissed) return;
        showOne();
        setTimeout(loop, 12000 + Math.random()*8000);
    }

    setTimeout(loop, 4000);
})();
</script>
