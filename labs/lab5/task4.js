const loadBtn = document.getElementById("loadBtn");
const result = document.getElementById("result");
const status = document.getElementById("status");

async function loadData() {
    loadBtn.disabled = true;
    status.textContent = "Загрузка данных...";

    try {
        const response = await fetch("https://jsonplaceholder.typicode.com/posts");

        if (!response.ok) {
            throw new Error(`Ошибка HTTP: ${response.status}`);
        }

        const data = await response.json();
        result.textContent = "";

        for (const post of data) {
            const p = document.createElement("p");
            p.textContent = post.title;
            result.appendChild(p);
        }

        status.textContent = `Загружено записей: ${data.length}`;
    } catch (error) {
        result.textContent = "";
        status.textContent = "Не удалось загрузить данные. Проверьте подключение к интернету.";
        console.error("Ошибка загрузки:", error);
    } finally {
        loadBtn.disabled = false;
    }
}

loadBtn.addEventListener("click", loadData);
