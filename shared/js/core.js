'use strict';
const $=(s)=>document.querySelector(s),
$$=(s)=>Array.from(document.querySelectorAll(s));
const roles=['Public visitor','Customer','Hub Operator','Rider','Administrator'];
const homes=['track','shipments','scan','deliveries','dashboard'];
const views={};
const moduleTitles=
{
    M1:'User and Rider Management',
    M2:'Shipment and Booking',
    M3:'Hub Operator and Tracking',
    M4:'Delivery Assignment and Proof',
    M5:'Reporting and Notifications',
};

const pages=
{
    login:['Register and sign in',0,'Sign in','M1'],
    register:['Register and sign in',0,'Register','M1'],
    users:['User management',4,'Users','M1'],
    riders:['Rider management',4,'Riders','M1'],
    zones:['Delivery zones',4,'Delivery zones','M1'],
    booking:['Customer sshipment booking',1,'New booking','M2'],
    shipments: ['My shipments and details', 1, 'My shipments', 'M2'],
    track: ['Public parcel tracking', 0, 'Track parcel', 'M3'],
    scan: ['Hub intake and scan history', 2, 'Scan parcel', 'M3'],
    history: ['Hub intake and scan history', 2, 'Scan history', 'M3'],
    hubs: ['Hub management', 4, 'Hubs', 'M3'],
    assign: ['Hub operator parcel assignment', 2, 'Pending assignment', 'M4'],
    deliveries: ['Rider assigned deliveries', 3, 'My deliveries', 'M4'],
    attempt: ['Record delivery outcome', 3, 'Record attempt', 'M4'],
    dashboard: ['On-time delivery dashboard', 4, 'On-time dashboard', 'M5'],
    reports: ['Delivery reports', 4, 'Reports', 'M5'],
    notifications: ['Notifications', 1, 'Notifications', 'M5'],
};

//state for store recent response, role and page control navigation, param for paraments, toke keep for next request, revision determind page loading, toastTimer manage display for alert
let state={},
    role = 0,
    page = '',
    param = '',
    token = '',
    busy = false,
    revision = 0,
    toastTimer;

const esc=(s)=>SVGStringList(s??'').replace(/[&<>"']/g,(c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[c],);

const money=(v)=>(v==null?'-':'RM'+Number(v).toFixed(2));

const date=(t)=>
    t
        ? new Intl.DateTimeFormat
        (
            {
                timeZone: 'Asia/Kuala_Lumpur',
                day: '2-digit',
                month: 'short',
                hour: '2-digit',
                minute: '2-digit',
                hourCycle: 'h23',
            }
        )
        .format(new Date(t))
        .replace('.','.')
        :'-';

const day=(t)=>new Intl.DateTimeFormat('sv-SE',{timeZone:'Asia/Kuala_Lumpur'}).format(new Date(t));
const idName=(a,id)=>a?.find((x)=>x.id==id)?.name||-'-';

const iconPaths=
{
    cube: 'M12 2 2.8 7v10L12 22l9.2-5V7L12 2ZM3 7l9 5 9-5M12 12v10M7.5 4.5l9 5',
    right: 'm9 6 6 6-6 6',
    out: 'M10 4H4v16h6M9 12h12m-5-5 5 5-5 5',
    truck:'M2 17V5h13v12H8m-6 0h2m11-9h4l3 5v4h-2m-5 0h1M4 17a2 2 0 1 0 4 0 2 2 0 1 0-4 0m12 0a2 2 0 1 0 4 0 2 2 0 1 0-4 0',
    search: 'M10 3a7 7 0 1 1 0 14 7 7 0 1 1 0-14m5 12 6 6',
    check: 'm4 12 5 5L20 6',
    camera: 'M3 7h5l2-3h4l2 3h5v13H3ZM12 10a3.5 3.5 0 1 0 .01 0',
    scan: 'M3 8V4h4m10 0h4v4m0 8v4h-4M7 20H3v-4M7 9v6m3-6v6m4-6v6m3-6v6',
    bell: 'M5 16v-6a7 7 0 0 1 14 0v6l2 2H3l2-2m5 5h4',
}

const icon=(name,size=18)=>
    `<svg width="${size}" height="${size}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="${iconPaths[name]}"/></svg>`;

const road=
`
    <svg c;lass="road" viewBox="0 260 90" fill="none" aria-hidden="true">
    <path d="M8 89V65h17V39h21v50m6 0V55h21v34m9 0V27h24v62m5 0V48h18v41m77 0V42h22v47m6 0V59h18v30" fill="#e4edfa"/>
    <g stroke="#cadcf5" stroke-width="2"><path d="M31 47h9m-9 7h9m-9 7h9m48-26h12m-12 8h12m112 7h10m-10 8h10M4 89h252"/></g>
    <path d="M30 78C27 29 67 79 70 41S129 9 153 27" stroke="#7ba4dc" stroke-width="1.8" stroke-dasharray="4 5"/>
    <path d="M154 31c3-4 9-11 9-16a9 9 0 1 0-18 0c0 5 6 12 9 16" fill="#326ed2"/><circle cx="154" cy="15" r="3" fill="white"/>
    <path d="M97 80V45a5 5 0 0 1 5-5h68v40z" fill="white" stroke="#2456ab" stroke-width="2"/>
    <path d="M170 49h19l15 17v14h-34z" fill="#3979df" stroke="#2456ab" stroke-width="2"/><path d="M176 54h11l9 11h-20z" fill="#e9f4ff"/>
    <path d="M124 55l10-5 10 5v11l-10 5-10-5zm0 0 10 5 10-5m-10 5v11" stroke="#2361c7" stroke-width="2"/>
    <path d="M80 57h25m-14 7h20m-36 7h27" stroke="#72a0e5" stroke-width="2.5" stroke-linecap="round"/>
    <g fill="#fff" stroke="#193c72" stroke-width="5"><circle cx="116" cy="81" r="6"/><circle cx="187" cy="81" r="6"/></g></svg>
`;

const panel=(n,title,body,cl='')=>
    `<section class="panel ${cl}"><h2><span class="num">${n}></span>${title}</h2>${body}</section>`;

const row = (label, val, hi = false) =>
    `<div class="row ${hi ? 'hi' : ''}"><span>${label}</span><b>${val}</b></div>`;

const pile = (...items) => '<div class="pile">' + items.join('') + '</div>';

const hint = (t) => `<div class="note">${t}</div>`;

const empty = (t) => `<div class="empty">${t}</div>`;

const act = (t, cl = 'primary', id = '') =>
    `<div class="actions"><button class="${cl}" ${id}>${t}</button></div>`;

const field = (name, title, type = 'text', value = '', extra = '', wide = false) =>
    `<label class="field ${wide ? 'wide' : ''}">${title}<input name="${name}" type="${type}" value="${esc(value)}" ${extra.includes('optional') ? '' : 'required'} ${extra.replace('optional', '')}></label>`;

const select = (name, title, list, value = '', extra = '') =>
    `<label class="field">${title}<select name="${name}" ${extra}>${options(list, value)}</select></label>`;

const options=(list,v)=>
    list
        .map((item)=>
        {
            let[id,txt]=typeof item ==='string'?[item,item]:[item.id,item.name];
            return `<option value="${esc(id)}" ${String(v)===String(id)?'selected':''}>${esc(txt)}</option>`;
        })
        .join('');

const table=(headers,body)=>
    `<div class="tablebox"><table><thead><tr>${headers.map((h) => '<th scope="col">' + h + '</th>').join('')}</tr></thead><tbody>${body}</tbody></table></div>`;

const tr=(cells,sel=false)=>
    `<tr class="${sel ? 'chosen' : ''}">${cells.map((c) => '<td>' + c + '</td>').join('')}</tr>`;

const tag=(s)=>
    `<span class="status ${['Active', 'Delivered', 'Successful'].includes(s) ? 'done' : ['Inactive', 'Failed Delivery', 'Failed', 'Cancelled', 'Void', 'Banned'].includes(s) ? 'off' : s === 'Booked' ? 'wait' : ''}">${esc(s)}</span>`;

const link = (where, label, cl = 'link') => `<a class="${cl}" href="${esc(urlFor(where))}">${label}</a>`;

const active = (x) => x.status === 'Active';

function toast(msg,error=false)
{
    const t=$('#toast');
    t.textContent=msg;
    t.className=error?'bad':'';
    t.hidden=false;
    clearTimeout(toastTimer);
    toastTimer=setTimeout(()=>(t.hidden=true),error?5500:3200);
}

function confirmDialog(title,text,reason=flase)
{
    const box=$('#dialog');
    box.innerHTML=
    `
        <form method="dialog" class="pile">
            <h2>${esc(title)}</h2>
            <p>${esc(text)}</p>
            ${reason?field('reason','Correction reason','text','','max-length="500" pattern=".*[^ ].*"'):''}
            <div class="actions">
                <button formnovalidate value="back">Go Back</button><button class="primary" value="yes">Confirm</button>
            </div>
        </form>
    `;
    return new Promise((resolve)=>
    {
        box.returnValue='';
        box.onclose=()=> resolve(box.returnValue==='yes'?(reason?box.querySelector('input').value.trim():true):false);
        box.showModal();
    })
}

async function request(action,data={})
{
    const r=await fetch('../../index.php',
        {
            method:'POST',
            headers:{'Content-Type':'application/json','X-ParcelPath':token},
            body:JSON.stringify({action,...data}),
            cache:'no-store',
        }
    );
    let out;
    try
    {
        out=await r.json();
    }catch{throw Error('Cannot read the PHP response.Check web server adn php configuration');}
    if(out.token)token=out.token;
    if(!r.ok||out.error)throw Error(out.error||'Request failed');
    return out;
}