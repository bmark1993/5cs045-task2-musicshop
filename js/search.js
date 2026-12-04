
//ajax java script
const box = document.querySelector('#search-form input');
const results = document.querySelector('#results');

if (box && results) {
    box.addEventListener('input', function () {
        // get the whole search results page in the background 
        fetch('index.php?q=' + encodeURIComponent(box.value))
            .then(response => response.text())
            .then(html => {
                // turn the text into a page, then copy only its table rows into ours */
                const page = new DOMParser().parseFromString(html, 'text/html');
                results.innerHTML = page.querySelector('#results').innerHTML;
            });
    });
}
