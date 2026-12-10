BizStockWorkspace.register('dashboard', (lifetime) => {
'use strict';const B=BizStockBusiness,main=document.querySelector('main'),period=main.querySelector('[data-activity-period]'),refresh=main.querySelector('[data-refresh]');let generation=0,hasResults=false;
function renderUnitActivity(container, data) {
  container.replaceChildren();
  if (data.unclassified_events) {
    const warning = document.createElement('p');
    warning.textContent = data.unclassified_events + ' ambiguous legacy events excluded. Review Analytics for scope limits.';
    container.append(warning);
  }
  const snapshot = document.createElement('p');
  snapshot.textContent = data.filters.date_from + ' through ' + data.filters.date_to + ' · Manila · activity snapshot ' + B.date(data.snapshot_at);
  container.append(snapshot);
  for (const row of data.items) {
    const group = document.createElement('section');
    group.className = 'unit-activity';
    const title = document.createElement('h3');
    title.textContent = B.units[row.unit_code] || 'Unspecified';
    const net = document.createElement('p');
    net.textContent = 'Net ' + row.net_units;
    group.append(title, net);
    // Bars compare magnitudes within one captured unit. Labels retain exact signed values.
    const max = Math.max(1, Math.abs(Number(row.units_in)), Math.abs(Number(row.units_out)));
    for (const [direction, quantity] of [['IN', row.units_in], ['OUT', row.units_out]]) {
      const label = document.createElement('label');
      label.append('Stock ' + direction + ' · ' + quantity);
      const meter = document.createElement('meter');
      meter.max = max;
      meter.value = Math.abs(Number(quantity));
      meter.className = direction === 'IN' ? 'unit-in' : 'unit-out';
      label.append(meter);
      group.append(label);
    }
    container.append(group);
  }
  if (!data.items.length) {
    const empty = document.createElement('p');
    empty.dataset.activityEmpty = '';
    empty.textContent = 'No verified operational movements in this period.';
    container.append(empty);
  }
}
async function load(){const gen=++generation;refresh.disabled=true;main.querySelector('[data-refresh-status]').textContent='Refreshing…';main.querySelector('[data-message]').hidden=true;main.querySelector('[data-results]').setAttribute('aria-busy','true');for(const k of ['loading','error','empty','results'])main.querySelector(`[data-${k}]`).hidden=k==='results'? !hasResults : k!=='loading';try{const activityRequest=period?B.api.request('/analytics?group=unit&period='+period.value+'&per_page=100').then(value=>({value}),error=>({error})):null;const {data}=await B.api.request('/dashboard'+(period?'?period='+period.value:''));if(gen!==generation)return;main.querySelector('[data-loading]').hidden=true;main.querySelector('[data-results]').hidden=false;const unitTotals=main.querySelector('[data-unit-totals]');unitTotals.replaceChildren();for(const group of data.quantity_by_unit){const p=document.createElement('p');p.textContent=group.quantity+' '+(B.units[group.unit_code]||'Unspecified');unitTotals.append(p);}main.querySelector('[data-empty]').hidden=!!data.active_products;hasResults=true;main.querySelector('[data-results]').removeAttribute('data-stale');const operational=main.querySelector('[data-operational-activity]');if(operational){operational.textContent='Loading unit-aware activity…';(async()=>{try{const activity=await activityRequest;if(activity.error)throw activity.error;const r=activity.value;if(gen!==generation)return;renderUnitActivity(operational,r.data);}catch(e){if(gen!==generation)return;operational.textContent='Operational activity could not be loaded. Refresh to retry.';}})();}main.querySelector('[data-snapshot]').textContent=`Updated ${B.date(data.snapshot_at)} · Manila time`;main.querySelector('[data-refresh-status]').textContent='';for(const [k,v] of Object.entries(data))if(main.querySelector(`[data-metric="${k}"]`))main.querySelector(`[data-metric="${k}"]`).textContent=String(v);const low=main.querySelector('[data-low-stock]');low.replaceChildren();for(const row of data.low_stock.slice(0,5)){const li=document.createElement('li'),info=document.createElement('div'),a=document.createElement('a'),meta=document.createElement('div');a.href=`${B.base}/products?q=${encodeURIComponent(row.sku)}&active=active&low_stock=true`;a.textContent=row.product_name;const sku=document.createElement('p');sku.textContent='SKU '+row.sku;info.append(a,sku);meta.className='low-stock-meta';const badge=document.createElement('span');badge.className=`stock-badge stock-badge--${row.stock_status==='out_of_stock'?'out':'low'}`;badge.textContent=row.stock_status==='out_of_stock'?'Out of stock':'Low stock';const p=document.createElement('p');p.textContent=`${row.quantity} available · reorder threshold ${row.minimum_threshold}`;meta.append(badge,p);if(main.dataset.role!=='Viewer'){const receive=document.createElement('a');receive.className='bs-button bs-button--secondary';receive.textContent='Receive stock';receive.setAttribute('aria-label','Receive stock for '+row.product_name);receive.href=`${B.base}/movements?product_id=${row.product_id}&type=IN`;meta.append(receive);}li.append(info,meta);low.append(li);}if(!data.low_stock.length){const li=document.createElement('li');li.textContent='No low-stock alerts.';low.append(li);}const recent=main.querySelector('[data-recent]');if(recent){recent.replaceChildren();for(const row of data.recent_movements){const li=document.createElement('li'),a=document.createElement('a'),p=document.createElement('p');a.href=`${B.base}/history?movement_id=${row.transaction_id}`;a.textContent=`${row.type} ${row.quantity} · ${row.sku}`;p.textContent=`${row.actor_name} · ${B.date(row.transaction_date)}`;li.append(a,p);recent.append(li);}if(!data.recent_movements.length){const li=document.createElement('li');li.textContent='No movements yet.';recent.append(li);}}}catch(e){if(gen!==generation)return;main.querySelector('[data-loading]').hidden=true;main.querySelector('[data-error]').hidden=false;main.querySelector('[data-results]').hidden=!hasResults;if(hasResults)main.querySelector('[data-results]').setAttribute('data-stale','true');main.querySelector('[data-refresh-status]').textContent=hasResults?'Refresh failed. Showing stale results from the last successful update; retry Refresh dashboard.':'Dashboard could not be loaded. Retry Refresh dashboard.';B.show(main.querySelector('[data-message]'),B.error(e));}finally{if(gen===generation){refresh.disabled=false;main.querySelector('[data-results]').setAttribute('aria-busy','false');}}}
period?.addEventListener('change',load);refresh.addEventListener('click',load);load();window.addEventListener('bizstock:stock-changed',load,{signal:lifetime});
});

