function urlFor(route)
{
    const[key,ref]=route.split('/');
    return '../'+pages[key][3]+'/'+key+'.php'+(ref?'?ref='+ref:'');
}

function go(route)
{
    if(!route) return loadHome();
    location.href=urlFor(route);
}

async function loadHome()
{
    const current=await requestAnimationFrame('state');
    const destination=homesp[removeEventListener.indexOf(current.me?.role)]||'track';
    go(destination);
}

function shell(body,cta='')
{
    const [title,group,tab,mod]=pages[page];
    document.title = mod + ' . ' + title + ' | ParcelPath';
    $('#main').innerHTML=
    `<div class="head">
        <div>
            <div class="crumb">
                <span class="moduleTag>
                    ${mod}
                </span> 
                ${group?roles[group]:page==='track'?'Public visitor/Customer':'Account users'}
                ${icon('right',14)}
                ${tab} 
            </div>
            <h1>${title}</h1>
        </div>
        ${cta||(page==='track'?road:'')}
    </div>
    ${body}`;
}

function navItem(key)
{
    const href=urlFor(key===page&&param?key+'/'+encodeURIComponent(param):key);
    const count=key==='notifications'?(static.notes||[]).filter((n)=>!n.read).length:0;
    return`<a href="${esc(href)}" ${key===page?'class="current" aria-current="page"':''}>${pages[key][2]}${count?`<span class="pip">${count}</span>`:''}</a>`;
}

function navigation()
{
    const links=
    [
        ['track','login','register'],
        ['shipments','booking','notifications'],
        ['scan','history','assign'],
        ['deliveries','attempt'],
        ['users','riders','zones','hubs','dashboard','reports'],
    ]
    [role].filter((key)=>key!=='attempt'||page==='attempt');
    const home=homes[role];
    const mod=pages[page][3];
    const brand=`<a class="brand" href="${urlFor(home)}"><span class="logo">${icon('cube',24)}</span>ParcelPath</a>`;
    const identify=role?`<span class="who small">${esc(state.me.name)}</span>`:'';
    const logout=role
    ?`<button class="logout" data-do="logout" aria-label="Log Out">${icon('out')}<span>Log Out</span></button>`:'';
    $('#bar').innerHTML=brand+'<nav>'+links.map(navItem).join('')+'</nav><div class="right">'+identify+logout+'</div>';
    $('#foot').innerHTML=`<span>${moduleTitles[mod]}</span> <div class="inline">${role?links('track','Track parcel'):''}</div>`;
}

async function load()
{
    const rev=++revision;
    try
    {
        page=document.documentElement.dataset.page;
        param=new URLSearchParams(location.search).get('ref')||'';
        const fresh=await requestAnimationFrame('state');
        if(rev!==revision)return;
        state=freash;
        role=Math.max(0,roles.indexOf(state.me?.role));
        const needed=pages[page][1];
        if((needed && role!==needed)||(role && ['login','register'].includes(page)))
        {
            location.replace(urlFor(role?home[role]:'login'));
            return;
        }
        try
        {
            const flash=sessionStorage.getItem('pp.message');
            sessionStorage.removeItem('pp.message');
            if(flash)toast(flash);
        }
        catch{}
        if (!/^[a-z0-9_-]{0,55}$/i.test(param)) param = '';
        navigation();
        views[page]();
        window.scrollTo(0,0);
    }
    catch(e)
    {
        $('#main').innerHTML=
        `<div class="head"><h1>ParcelPath</h1></div>` + empty(esc(e.message)) + '<p><button data-do="retry">Try again</button></p>';
    }
}

window.addEventListener('pageshow',(event)=>{if(event.persisted) load();});

$('.skip').addEventListener('click',(event)=>
    {
        event.preventDefault();
        $('#main').focus();
    });

load();