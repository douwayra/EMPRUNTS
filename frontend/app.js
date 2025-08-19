// Gestion de la navigation
function showPage(page) {
  if (page === 'books') loadBooks();
  if (page === 'loans') loadLoans();
}

// Affichage de la liste des livres
async function loadBooks() {
  const main = document.getElementById('main-content');
  main.innerHTML = '<h2>Liste des livres</h2><div id="books-list" class="list"></div>';
  const res = await fetch('/api/books');
  const books = await res.json();
  const list = document.getElementById('books-list');
  books.forEach(book => {
    const card = document.createElement('div');
    card.className = 'card';
    card.innerHTML = `<h3>${book.title}</h3><p>Auteur : ${book.author}</p><p>Catégorie : ${book.category}</p><button onclick="showBook(${book.id})">Détails</button>`;
    list.appendChild(card);
  });
}

// Détail d'un livre
async function showBook(id) {
  const main = document.getElementById('main-content');
  const res = await fetch(`/api/books/${id}`);
  const book = await res.json();
  main.innerHTML = `<div class="card"><h2>${book.title}</h2><p>Auteur : ${book.author}</p><p>Catégorie : ${book.category}</p><p>Disponibilité : ${book.available ? 'Oui' : 'Non'}</p><button onclick="showLoanForm(${book.id})">Emprunter</button><button onclick="showPage('books')">Retour</button></div>`;
}

// Formulaire d'emprunt
function showLoanForm(bookId) {
  const main = document.getElementById('main-content');
  main.innerHTML = `<div class="card"><h2>Emprunter ce livre</h2><form onsubmit="submitLoan(event, ${bookId})"><label>Votre ID utilisateur : <input type="number" name="user_id" required></label><button type="submit">Emprunter</button></form><button onclick="showBook(${bookId})">Annuler</button></div>`;
}

// Soumission d'un emprunt
async function submitLoan(e, bookId) {
  e.preventDefault();
  const user_id = e.target.user_id.value;
  const res = await fetch('/api/loans', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ user_id, book_id: bookId })
  });
  if (res.ok) {
    alert('Emprunt enregistré !');
    showPage('loans');
  } else {
    alert('Erreur lors de l\'emprunt.');
  }
}

// Liste des emprunts
async function loadLoans() {
  const main = document.getElementById('main-content');
  main.innerHTML = '<h2>Liste des emprunts</h2><div id="loans-list" class="list"></div>';
  const res = await fetch('/api/loans');
  const loans = await res.json();
  const list = document.getElementById('loans-list');
  loans.forEach(loan => {
    const card = document.createElement('div');
    card.className = 'card';
    card.innerHTML = `<h3>Livre #${loan.book_id}</h3><p>Utilisateur : ${loan.user_id}</p><p>Date d'emprunt : ${loan.borrowed_at}</p><button onclick="showLoan(${loan.id})">Détails</button>`;
    list.appendChild(card);
  });
}

// Détail d'un emprunt
async function showLoan(id) {
  const main = document.getElementById('main-content');
  const res = await fetch(`/api/loans/${id}`);
  const loan = await res.json();
  main.innerHTML = `<div class="card"><h2>Emprunt #${loan.id}</h2><p>Livre : ${loan.book_id}</p><p>Utilisateur : ${loan.user_id}</p><p>Date d'emprunt : ${loan.borrowed_at}</p><p>Date de retour : ${loan.returned_at || 'Non rendu'}</p>${!loan.returned_at ? `<button onclick="returnLoan(${loan.id})">Rendre</button>` : ''}<button onclick="showPage('loans')">Retour</button></div>`;
}

// Rendre un livre
async function returnLoan(id) {
  const res = await fetch(`/api/loans/${id}/return`, { method: 'PUT' });
  if (res.ok) {
    alert('Livre rendu !');
    showPage('loans');
  } else {
    alert('Erreur lors du retour.');
  }
}

// Page par défaut
showPage('books');
