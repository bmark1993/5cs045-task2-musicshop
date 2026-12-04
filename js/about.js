let file = "https://en.wikipedia.org/w/rest.php/v1/page/Guitar/html?redirect=true&stash=false&flavor=view";

// Fetch a file
fetch(file)
  .then(response => response.text())
  .then(data => myDisplayer(data));

// Function to display the first 3 paragraphs
function myDisplayer(text) {
  // DOMParser read HTML so removes issue with API turning the page function to fully for wikipedia. 
  const page = new DOMParser().parseFromString(text, 'text/html');

  // all paragraphs from the intro section of the article 
  const paragraphs = page.querySelectorAll('section[data-mw-section-id="0"] > p');

  let result = '';
  let count = 0;

  for (let i = 0; i < paragraphs.length; i++) {
    // skip empty paragraphs, stop after 3
    if (count < 3 && paragraphs[i].textContent.trim() !== '') {
      result = result + paragraphs[i].textContent + '\n\n';
      count++;
    }
  }

  // innerText = plain text only, no HTML
  document.getElementById("demo").innerText = result;
}                                      
