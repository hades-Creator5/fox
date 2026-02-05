// PAS DIT AAN NAAR JOUW XAMPP PAD!
const backend_url = "http://localhost/fox/api.php";

async function search() {
    const query = document.querySelector('#searchInput').value;
    const resultDiv = document.querySelector('#result');
    const historyDiv = document.querySelector('#searchHistory');
    
    resultDiv.innerHTML = '<p class="loading">🦊 Searching...</p>';
    historyDiv.innerHTML = '';
    
    try {
        // Zoek in database
        const dbResponse = await fetch(`${backend_url}?query=${encodeURIComponent(query)}&source=database`);
        const dbData = await dbResponse.json();
        
        // Haal random fox
        const apiResponse = await fetch(`${backend_url}?source=api`);
        const apiData = await apiResponse.json();
        
        resultDiv.innerHTML = '';
        
        // Zoekgeschiedenis
        if (dbData.search_history?.length > 0) {
            historyDiv.innerHTML = '<h3>📜 Recent searches:</h3><div class="tags">';
            dbData.search_history.forEach(item => {
                historyDiv.innerHTML += `<span class="tag">${item.term}</span>`;
            });
            historyDiv.innerHTML += '</div>';
        }
        
        // Random fox
        if (apiData.results) {
            resultDiv.innerHTML += `
                <div class="section">
                    <h2>🎲 Random Fox</h2>
                    <div class="card random">
                        <img src="${apiData.results.image}" alt="Random Fox">
                        <a href="${apiData.results.link}" target="_blank">View Source</a>
                    </div>
                </div>
            `;
        }
        
        // Database resultaten
        if (dbData.results?.length > 0) {
            resultDiv.innerHTML += `
                <div class="section">
                    <h2>🔍 Found ${dbData.results.length} fox(es) for "${query}"</h2>
                    <div class="grid">
            `;
            
            dbData.results.forEach(fox => {
                resultDiv.innerHTML += `
                    <div class="card">
                        <img src="${fox.image_url}" alt="${fox.name}">
                        <h3>${fox.name}</h3>
                        <p class="species">${fox.species}</p>
                        <p>${fox.description}</p>
                        <div class="info">
                            <p><strong>🌍</strong> ${fox.habitat}</p>
                            <p><strong>⚖️</strong> ${fox.weight}</p>
                            <p><strong>📏</strong> ${fox.length}</p>
                        </div>
                    </div>
                `;
            });
            
            resultDiv.innerHTML += '</div></div>';
        } else if (query) {
            resultDiv.innerHTML += '<p class="no-results">No foxes found 😢</p>';
        }
        
    } catch (error) {
        console.error('Error:', error);
        resultDiv.innerHTML = '<p class="error">❌ Error: ' + error.message + '</p>';
    }
}

document.querySelector('#searchForm').addEventListener('submit', (e) => {
    e.preventDefault();
    search();
});