/* SoftBlog — tiny JS only (no frameworks) */

const POSTS = [
  {
    id: "soft-start",
    title: "A soft start to simple design",
    description: "How to make layouts feel modern using spacing, subtle shadows, and gentle color.",
    category: "Design",
    date: "2026-04-01",
    readTime: "4 min",
    image: "./assets/cover-1.svg",
    contentHtml: `
      <p>
        Simple design isn’t empty design. It’s a calm layout that helps the reader focus.
        When in doubt, choose fewer elements and give them space to breathe.
      </p>
      <h2>What makes it feel modern?</h2>
      <ul>
        <li>Consistent spacing scale</li>
        <li>Soft border-radius and subtle shadows</li>
        <li>One primary color for accents</li>
        <li>Readable line-height and a clean font</li>
      </ul>
      <p>
        The goal is a UI that feels friendly and clear. This page is intentionally lightweight:
        only HTML, CSS, and a little JavaScript.
      </p>
    `,
  },
  {
    id: "writing-flow",
    title: "Writing for readability",
    description: "Small tweaks—short paragraphs and clear headings—make posts easier to read.",
    category: "Writing",
    date: "2026-04-07",
    readTime: "5 min",
    image: "./assets/cover-2.svg",
    contentHtml: `
      <p>
        Great writing is also good formatting: comfortable line length, clear hierarchy,
        and generous spacing between sections.
      </p>
      <h2>A quick checklist</h2>
      <ul>
        <li>Use short paragraphs (2–4 lines)</li>
        <li>Prefer headings to long blocks of text</li>
        <li>Keep your tone consistent</li>
        <li>Remove anything that doesn’t help the reader</li>
      </ul>
      <p>
        You don’t need a complex theme to look professional. Consistency beats complexity.
      </p>
    `,
  },
  {
    id: "minimal-js",
    title: "Minimal JavaScript, maximum comfort",
    description: "A tiny touch of JS can improve UX: mobile menu, search, and comments.",
    category: "Frontend",
    date: "2026-04-12",
    readTime: "3 min",
    image: "./assets/cover-3.svg",
    contentHtml: `
      <p>
        JavaScript can stay small and still add meaningful interactions:
        toggling a menu, filtering cards, and adding comments without refreshing.
      </p>
      <h2>Keep it tiny</h2>
      <ul>
        <li>Use data-attributes for hooks</li>
        <li>Prefer event delegation when it fits</li>
        <li>Store small data in localStorage</li>
      </ul>
      <p>
        This demo stores comments per post locally in your browser (so it works without a backend).
      </p>
    `,
  },
];

function $(selector, root = document) {
  return root.querySelector(selector);
}

function $all(selector, root = document) {
  return Array.from(root.querySelectorAll(selector));
}

function formatDate(iso) {
  try {
    const d = new Date(iso);
    return d.toLocaleDateString(undefined, { year: "numeric", month: "short", day: "2-digit" });
  } catch {
    return iso;
  }
}

function escapeHtml(str) {
  return String(str).replace(/[&<>"']/g, (ch) => {
    switch (ch) {
      case "&":
        return "&amp;";
      case "<":
        return "&lt;";
      case ">":
        return "&gt;";
      case '"':
        return "&quot;";
      case "'":
        return "&#039;";
      default:
        return ch;
    }
  });
}

function getParam(name) {
  return new URLSearchParams(window.location.search).get(name);
}

function setYear() {
  const year = String(new Date().getFullYear());
  $all("[data-year]").forEach((el) => (el.textContent = year));
}

/* Mobile menu */
function setupMobileMenu() {
  const header = $("[data-header]");
  const toggle = $("[data-nav-toggle]");
  const nav = $("[data-nav]");
  if (!header || !toggle || !nav) return;

  const close = () => {
    header.classList.remove("is-open");
    toggle.setAttribute("aria-expanded", "false");
  };

  toggle.addEventListener("click", () => {
    const isOpen = header.classList.toggle("is-open");
    toggle.setAttribute("aria-expanded", String(isOpen));
  });

  nav.addEventListener("click", (e) => {
    const a = e.target.closest("a");
    if (!a) return;
    close();
  });

  document.addEventListener("keydown", (e) => {
    if (e.key === "Escape") close();
  });

  document.addEventListener("click", (e) => {
    if (!header.classList.contains("is-open")) return;
    if (e.target.closest("[data-header]")) return;
    close();
  });
}

/* Home (cards + search) */
function renderHome() {
  const grid = $("[data-posts-grid]");
  if (!grid) return;

  const note = $("[data-results-note]");
  const form = $("[data-search]");
  const input = $("[data-search-input]");

  const state = { q: "" };

  function filteredPosts() {
    const q = state.q.trim().toLowerCase();
    if (!q) return POSTS;
    return POSTS.filter((p) => {
      const hay = `${p.title} ${p.description} ${p.category}`.toLowerCase();
      return hay.includes(q);
    });
  }

  function cardHtml(p) {
    const href = `./post.html?id=${encodeURIComponent(p.id)}`;
    return `
      <article class="card">
        <div class="card-media">
          <img src="${p.image}" alt="" loading="lazy" />
        </div>
        <div class="card-body">
          <span class="badge">${escapeHtml(p.category)}</span>
          <h3 class="card-title">${escapeHtml(p.title)}</h3>
          <p class="card-desc">${escapeHtml(p.description)}</p>
          <div class="card-actions">
            <span class="meta">${escapeHtml(formatDate(p.date))} • ${escapeHtml(p.readTime)}</span>
            <a class="btn btn-primary" href="${href}">Read More</a>
          </div>
        </div>
      </article>
    `;
  }

  function render() {
    const posts = filteredPosts();
    grid.innerHTML = posts.map(cardHtml).join("");
    if (note) {
      note.textContent =
        state.q.trim().length === 0
          ? `${posts.length} posts`
          : `${posts.length} result${posts.length === 1 ? "" : "s"} for “${state.q.trim()}”`;
    }
  }

  if (form && input) {
    form.addEventListener("submit", (e) => {
      e.preventDefault();
      state.q = input.value;
      render();
    });

    input.addEventListener("input", () => {
      state.q = input.value;
      render();
    });
  }

  render();
}

/* Post page (content + comments) */
function renderPost() {
  const root = $("[data-post-root]");
  if (!root) return;

  const id = getParam("id") || POSTS[0]?.id;
  const post = POSTS.find((p) => p.id === id) || POSTS[0];
  if (!post) return;

  const img = $("[data-post-image]");
  const title = $("[data-post-title]");
  const desc = $("[data-post-desc]");
  const meta = $("[data-post-meta]");
  const content = $("[data-post-content]");

  if (img) {
    img.src = post.image;
    img.alt = "";
  }
  if (title) title.textContent = post.title;
  if (desc) desc.textContent = post.description;
  if (meta) meta.textContent = `${formatDate(post.date)} • ${post.readTime} • ${post.category}`;
  if (content) content.innerHTML = post.contentHtml;

  document.title = `SoftBlog — ${post.title}`;

  setupComments(post.id);
}

function commentsKey(postId) {
  return `softblog:comments:${postId}`;
}

function loadComments(postId) {
  const raw = localStorage.getItem(commentsKey(postId));
  if (!raw) return [];
  try {
    const parsed = JSON.parse(raw);
    return Array.isArray(parsed) ? parsed : [];
  } catch {
    return [];
  }
}

function saveComments(postId, comments) {
  localStorage.setItem(commentsKey(postId), JSON.stringify(comments));
}

function setupComments(postId) {
  const list = $("[data-comments-list]");
  const note = $("[data-comments-note]");
  const form = $("[data-comment-form]");
  const clearBtn = $("[data-clear-comments]");
  if (!list || !form) return;

  let comments = loadComments(postId);

  function commentItemHtml(c) {
    return `
      <li class="comment">
        <div class="comment-top">
          <span class="comment-name">${escapeHtml(c.name)}</span>
          <span class="comment-date">${escapeHtml(formatDate(c.date))}</span>
        </div>
        <p class="comment-msg">${escapeHtml(c.message)}</p>
      </li>
    `;
  }

  function render() {
    list.innerHTML = comments.map(commentItemHtml).join("");
    if (note) {
      note.textContent =
        comments.length === 0 ? "Be the first to comment." : `${comments.length} comment(s)`;
    }
  }

  form.addEventListener("submit", (e) => {
    e.preventDefault();
    const fd = new FormData(form);
    const name = String(fd.get("name") || "").trim();
    const message = String(fd.get("message") || "").trim();
    if (name.length < 2 || message.length < 3) return;

    comments = [
      {
        id: crypto?.randomUUID ? crypto.randomUUID() : String(Date.now()),
        name,
        message,
        date: new Date().toISOString(),
      },
      ...comments,
    ];

    saveComments(postId, comments);
    form.reset();
    render();
  });

  if (clearBtn) {
    clearBtn.addEventListener("click", () => {
      comments = [];
      saveComments(postId, comments);
      render();
    });
  }

  render();
}

/* Boot */
document.addEventListener("DOMContentLoaded", () => {
  setYear();
  setupMobileMenu();
  renderHome();
  renderPost();
});

