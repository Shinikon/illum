document.addEventListener("DOMContentLoaded", () => {
  // === Открытие модалок ===
  const openTriggers = {
    "open-basic": "subscription-modal",
    "open-premium": "subscription-modal",
    // Добавьте "open-signin": "signin-modal" и т.д., если они появятся
  };

  Object.entries(openTriggers).forEach(([buttonId, modalId]) => {
    const button = document.getElementById(buttonId);
    if (button) {
      button.addEventListener("click", () => {
        const modal = document.getElementById(modalId);
        if (modal) {
          modal.style.display = "flex";
          const plan = buttonId === "open-basic" ? "BASIC" : "PREMIUM";
          document.getElementById("selected-plan").textContent = plan;
          document.getElementById(
            "subscription-title"
          ).textContent = `Subscription: ${plan}`;
        }
      });
    }
  });

  // === Закрытие модалок по крестикам ===
  document.querySelectorAll(".modal-close-button").forEach((button) => {
    button.addEventListener("click", () => {
      const modalType = button.getAttribute("data-modal");
      const modalMap = {
        subscription: "subscription-modal",
        // signin: "signin-modal",
        // signup: "signup-modal"
      };
      const modalId = modalMap[modalType];
      if (modalId && document.getElementById(modalId)) {
        document.getElementById(modalId).style.display = "none";
      }
    });
  });

  // === Закрытие по клику вне модального окна ===
  document.querySelectorAll(".modal-overlay").forEach((overlay) => {
    overlay.addEventListener("click", (e) => {
      if (e.target === overlay) {
        overlay.style.display = "none";
      }
    });
  });

  // === Поиск по фильмам (оставлен как в вашем коде) ===
  const films = [

    {
    title: "Squid Game",
    date: "17/09/21",
    genre: "Anti-utopian Survival Thriller",
    rating: "IMBd 8.7",
    description:
      "The series tells the story of a group of people, including series protagonist Seong Gi-hun, who risk their lives in a mysterious survival game called the Squid Games for a ₩45.6 billion prize. It was released worldwide on September 17, 2021, on the streaming service Netflix. The title of the series draws from a similarly named Korean children's game.",
      img: "assets/img/squidGame.svg",
  },
  {
    title: "Euphoria",
    date: "15/07/16",
    genre: "Science Fiction Horror",
    rating: "IMBd 8.7",
    description:
      "A group of young friends in a small town uncover a series of supernatural mysteries and government conspiracies while searching for their missing friend.",
      img: "assets/img/euphoria.svg",
  },
  {
    title: "The Whitcher",
    date: "04/11/16",
    genre: "Historical Drama",
    rating: "IMBd 8.7",
    description:
      "The Crown chronicles the reign of Queen Elizabeth II and the events that shaped the second half of the 20th century.",
      img: "assets/img/witcher.svg",
  },
  {
    title: "Arcane",
    date: "02/05/17",
    genre: "Heist Crime Drama",
    rating: "IMBd 8.3",
    description:
      "A criminal mastermind who goes by 'The Professor' plans the biggest heist in recorded history, aiming to print billions of euros in the Royal Mint of Spain.",
      img: "assets/img/arcane.svg",
  },
  ];

  function renderFilms(list) {
    const container = document.getElementById("film-list");
    if (!container) return;
    if (list.length === 0) {
      container.innerHTML = "<p>Ничего не найдено.</p>";
      return;
    }
    container.innerHTML = list
      .map(
        (film) => `
      <div class="filmDesc__item">
        <img src="${film.img}" alt="${film.title}" />
        <div>
          <h3>${film.title}</h3>
          <p><small>${film.date} • ${film.genre} • ${film.rating}</small></p>
          <p>${film.description}</p>
        </div>
      </div>
    `
      )
      .join("");
  }

  const searchInput = document.getElementById("search-input");
  if (searchInput) {
    searchInput.addEventListener("input", (e) => {
      const q = e.target.value.trim().toLowerCase();
      const filtered = q
        ? films.filter(
            (f) =>
              f.title.toLowerCase().includes(q) ||
              f.genre.toLowerCase().includes(q) ||
              f.description.toLowerCase().includes(q)
          )
        : films;
      renderFilms(filtered);
    });
    renderFilms(films);
  }

  // === Обработка формы оплаты ===
  const paymentForm = document.getElementById("payment-form");
  if (paymentForm) {
    paymentForm.addEventListener("submit", (e) => {
      e.preventDefault();
      alert("Демо-оплата успешно завершена!");
      document.getElementById("subscription-modal").style.display = "none";
    });
  }
});
