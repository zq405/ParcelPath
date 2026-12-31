function directoryPanel(k,t)
{
    const n=1;
    const rows=state[k]||[],add=['zones','hubs'].includes(k);
    const form=add?
    `<form class="pile" data-action="create">
        <input type="hidden" name="kind" value="${k}">
        <div class="fields">
            ${field('name',k==='zones'?'Zone name':'Hub name','text','','maxlength="100"')}
            ${field('detail',k==='zones'?'Description':'Location','text','','maxlength="255')}
        </div>
        ${act(k==='zones'?'Add zone':'Add hub')}
    </form>`:'';
    return panel
    (
        n,t,
        (rows.length? table
        (
            ['Name', 'Status', 'Action'],
            rows
                .map((x) =>
                tr
                ([
                    esc(x.name) + '<small>' + esc(x.detail || x.role || idName(state.zones, x.zone)) + '</small>',
                    tag(x.status),
                    k === 'users' && x.id === state.me.id
                    ? 'You'
                    : `<button data-do="toggle" data-id="${x.id}" data-kind="${k}">${active(x) ? 'Deactivate' : 'Activate'}</button>`,
                ]),
                )
                .join(''),
         )
        : empty('No records.')) + form,
    );
}

//get record from state[k], only zones and hub create form by concatenating fields
//use hidden field seperate area and station