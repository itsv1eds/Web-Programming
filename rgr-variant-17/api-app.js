const apiForm = document.querySelector('#api-form');
const apiList = document.querySelector('#api-list');
const apiStatus = document.querySelector('#api-status');
const apiReload = document.querySelector('#api-reload');

let tickets = [];
let csrfToken = '';
let busy = false;

function setBusy(state) {
    busy = state;
    apiReload.disabled = state;
    apiForm.querySelectorAll('input, textarea, select, button').forEach(el => {
        el.disabled = state;
    });
}

async function apiRequest(payload) {
    const options = payload === undefined ? {} : {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-Token': csrfToken
        },
        body: JSON.stringify(payload)
    };
    let res;
    try {
        res = await fetch('api-tickets.php', options);
    } catch {
        throw new Error('Ошибка сети: не удалось связаться с сервером.');
    }
    let data;
    try {
        data = await res.json();
    } catch {
        throw new Error('Сервер вернул некорректный JSON.');
    }
    if (!res.ok) {
        throw new Error(data.error || `Ошибка HTTP ${res.status}`);
    }
    return data;
}

function renderTickets() {
    apiForm.hidden = csrfToken === '';
    apiList.replaceChildren();
    if (tickets.length === 0) {
        const p = document.createElement('p');
        p.textContent = 'Список заявок пуст.';
        apiList.append(p);
        return;
    }
    for (const item of tickets) {
        const card = document.createElement('article');
        card.className = 'card';

        const badge = document.createElement('span');
        badge.className = 'tag';
        badge.textContent = `Статус: ${item.status}`;

        const title = document.createElement('h3');
        title.textContent = item.title;

        const meta = document.createElement('p');
        meta.className = 'meta';
        meta.textContent = item.created_at;

        const desc = document.createElement('p');
        desc.textContent = item.content;

        card.append(badge, title, meta, desc);

        if (csrfToken !== '') {
            const delBtn = document.createElement('button');
            delBtn.type = 'button';
            delBtn.textContent = 'Удалить';
            delBtn.addEventListener('click', async () => {
                if (busy || !confirm('Удалить эту заявку?')) return;
                setBusy(true);
                apiStatus.textContent = 'Удаление заявки…';
                try {
                    const data = await apiRequest({ action: 'delete', id: item.id });
                    tickets = tickets.filter(t => Number(t.id) !== Number(data.deleted));
                    renderTickets();
                    apiStatus.textContent = 'Заявка удалена.';
                } catch (err) {
                    apiStatus.textContent = err.message;
                } finally {
                    setBusy(false);
                }
            });
            card.append(delBtn);
        }
        apiList.append(card);
    }
}

async function loadTickets() {
    if (busy) return;
    setBusy(true);
    apiStatus.textContent = 'Загрузка заявок…';
    try {
        const data = await apiRequest();
        csrfToken = typeof data.csrf === 'string' ? data.csrf : '';
        tickets = Array.isArray(data.tickets) ? data.tickets : [];
        renderTickets();
        apiStatus.textContent = `Загружено заявок: ${tickets.length}.`;
    } catch (err) {
        apiStatus.textContent = err.message;
    } finally {
        setBusy(false);
    }
}

apiForm.addEventListener('submit', async event => {
    event.preventDefault();
    if (busy) return;
    const fd = new FormData(apiForm);
    const payload = {
        action: 'create',
        title: fd.get('title'),
        status: fd.get('status'),
        content: fd.get('content')
    };
    setBusy(true);
    apiStatus.textContent = 'Отправка заявки…';
    try {
        const data = await apiRequest(payload);
        tickets.unshift(data.item);
        renderTickets();
        apiForm.reset();
        apiStatus.textContent = 'Заявка добавлена.';
    } catch (err) {
        apiStatus.textContent = err.message;
    } finally {
        setBusy(false);
    }
});

apiReload.addEventListener('click', loadTickets);
loadTickets();
