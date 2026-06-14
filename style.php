<?php
// style.php — Shared CSS partial
// Usage: include 'style.php';
?>
<link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
  :root {
    --primary: #62A79A;
    --primary-d: #4a8b7e;
    --primary-l: #8ec5ba;
    --primary-pale: #e8f5f3;
    --cream: #fdfaf7;
    --warm: #f5ede4;
    --brown: #5c3d2e;
    --brown-l: #8b6347;
    --text: #2c2018;
    --muted: #7a6a5e;
    --danger: #d94f4f;
    --danger-l: #fdeaea;
    --success: #3a9b6f;
    --success-l: #e4f5ee;
    --warning: #d4870a;
    --warning-l: #fef3dc;
    --shadow: rgba(98, 167, 154, .15);
    --border: #e4ddd6;
  }

  *,
  *::before,
  *::after {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
  }

  html {
    scroll-behavior: smooth;
  }

  body {
    background: var(--cream);
    font-family: 'DM Sans', sans-serif;
    color: var(--text);
    min-height: 100vh;
    display: flex;
    flex-direction: column;
  }

  /* ── NAVIGATION ── */
  nav {
    background: var(--brown);
    padding: .85rem 2rem;
    display: flex;
    align-items: center;
    gap: 1.5rem;
    position: sticky;
    top: 0;
    z-index: 200;
    box-shadow: 0 2px 16px rgba(0, 0, 0, .2);
  }

  .nav-brand {
    font-family: 'DM Serif Display', serif;
    font-size: 1.45rem;
    color: #fdfaf7;
    text-decoration: none;
    margin-right: auto;
    letter-spacing: .02em;
  }

  .nav-brand span {
    color: var(--primary-l);
  }

  nav a {
    color: #d4c5b8;
    text-decoration: none;
    font-size: .82rem;
    letter-spacing: .07em;
    text-transform: uppercase;
    font-weight: 600;
    padding: .4rem .9rem;
    border-radius: 20px;
    transition: background .2s, color .2s;
    white-space: nowrap;
  }

  nav a:hover,
  nav a.active {
    background: var(--primary);
    color: #fff;
  }

  /* ── PAGE HEADER ── */
  .page-header {
    background: linear-gradient(135deg, var(--warm) 0%, #ede5db 100%);
    padding: 2.2rem 2rem 1.8rem;
    border-bottom: 3px solid var(--primary-l);
  }

  .page-header-inner {
    max-width: 1300px;
    margin: 0 auto;
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 1.2rem;
  }

  .page-header h1 {
    font-family: 'DM Serif Display', serif;
    font-size: 1.9rem;
    color: var(--brown);
  }

  .page-header p {
    color: var(--muted);
    font-size: .9rem;
    margin-top: .2rem;
  }

  /* ── STAT CHIPS ── */
  .stats {
    display: flex;
    gap: .8rem;
    flex-wrap: wrap;
    margin-left: auto;
  }

  .stat-chip {
    background: #fff;
    border: 1.5px solid var(--primary-l);
    border-radius: 14px;
    padding: .55rem 1.1rem;
    text-align: center;
    min-width: 90px;
  }

  .stat-chip .sc-val {
    font-family: 'DM Serif Display', serif;
    font-size: 1.35rem;
    color: var(--primary-d);
  }

  .stat-chip .sc-lbl {
    font-size: .68rem;
    color: var(--muted);
    text-transform: uppercase;
    letter-spacing: .08em;
    margin-top: .1rem;
  }

  /* ── ALERTS ── */
  .alert {
    padding: .9rem 1.3rem;
    border-radius: 12px;
    margin-bottom: 1.4rem;
    font-size: .9rem;
    display: flex;
    align-items: flex-start;
    gap: .6rem;
  }

  .alert-success {
    background: var(--success-l);
    border: 1.5px solid #78c9a4;
    color: #2a7a55;
  }

  .alert-error {
    background: var(--danger-l);
    border: 1.5px solid #f4a0a0;
    color: var(--danger);
  }

  .alert-warning {
    background: var(--warning-l);
    border: 1.5px solid #f0c060;
    color: var(--warning);
  }

  /* ── FORM ELEMENTS ── */
  label {
    display: block;
    font-size: .75rem;
    letter-spacing: .08em;
    text-transform: uppercase;
    color: var(--muted);
    font-weight: 600;
    margin-bottom: .35rem;
  }

  label .req {
    color: var(--primary);
    margin-left: 2px;
  }

  input[type=text],
  input[type=number],
  input[type=search],
  select,
  textarea {
    width: 100%;
    padding: .65rem .95rem;
    border: 1.5px solid var(--border);
    border-radius: 10px;
    font-family: 'DM Sans', sans-serif;
    font-size: .92rem;
    color: var(--text);
    background: #fff;
    transition: border .2s, box-shadow .2s;
    outline: none;
  }

  input:focus,
  select:focus,
  textarea:focus {
    border-color: var(--primary);
    box-shadow: 0 0 0 3px rgba(98, 167, 154, .2);
  }

  input[readonly] {
    background: #f5f2ef;
    color: var(--muted);
    cursor: not-allowed;
  }

  /* ── BUTTONS ── */
  .btn {
    display: inline-flex;
    align-items: center;
    gap: .4rem;
    padding: .6rem 1.3rem;
    border: none;
    border-radius: 50px;
    font-family: 'DM Sans', sans-serif;
    font-size: .83rem;
    font-weight: 600;
    letter-spacing: .06em;
    text-transform: uppercase;
    cursor: pointer;
    text-decoration: none;
    transition: background .2s, transform .15s, box-shadow .2s;
    white-space: nowrap;
  }

  .btn:hover {
    transform: translateY(-1px);
  }

  .btn-primary {
    background: var(--primary);
    color: #fff;
    box-shadow: 0 3px 12px var(--shadow);
  }

  .btn-primary:hover {
    background: var(--primary-d);
  }

  .btn-brown {
    background: var(--brown);
    color: #fdfaf7;
  }

  .btn-brown:hover {
    background: #3e2a1e;
  }

  .btn-danger {
    background: var(--danger);
    color: #fff;
  }

  .btn-danger:hover {
    background: #b03030;
  }

  .btn-success {
    background: var(--success);
    color: #fff;
  }

  .btn-success:hover {
    background: #2d7a57;
  }

  .btn-warning {
    background: var(--warning);
    color: #fff;
  }

  .btn-warning:hover {
    background: #b56e00;
  }

  .btn-ghost {
    background: transparent;
    color: var(--muted);
    border: 1.5px solid var(--border);
  }

  .btn-ghost:hover {
    background: var(--warm);
    color: var(--text);
  }

  .btn-sm {
    padding: .35rem .85rem;
    font-size: .75rem;
  }

  .btn-full {
    width: 100%;
    justify-content: center;
  }

  /* ── CARDS ── */
  .card {
    background: #fff;
    border-radius: 18px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, .07);
    overflow: hidden;
  }

  .card-header {
    background: linear-gradient(135deg, var(--warm), #ede0d4);
    padding: 1rem 1.5rem;
    font-size: .75rem;
    letter-spacing: .1em;
    text-transform: uppercase;
    color: var(--brown-l);
    font-weight: 700;
    border-bottom: 1px solid var(--border);
  }

  .card-body {
    padding: 1.5rem;
  }

  /* ── TABLE ── */
  .table-wrap {
    overflow-x: auto;
  }

  table {
    width: 100%;
    border-collapse: collapse;
    background: #fff;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 4px 20px rgba(0, 0, 0, .07);
  }

  thead tr {
    background: var(--brown);
  }

  thead th {
    color: #d4c5b8;
    padding: .85rem .8rem;
    font-size: .7rem;
    letter-spacing: .1em;
    text-transform: uppercase;
    text-align: left;
    white-space: nowrap;
    font-weight: 600;
  }

  tbody tr {
    border-bottom: 1px solid var(--warm);
    transition: background .15s;
  }

  tbody tr:last-child {
    border-bottom: none;
  }

  tbody tr:hover {
    background: var(--primary-pale);
  }

  td {
    padding: .75rem .8rem;
    font-size: .88rem;
  }

  tfoot td {
    background: var(--warm);
    font-weight: 700;
    padding: .8rem .8rem;
    font-size: .9rem;
  }

  /* ── STATUS BADGES ── */
  .badge {
    display: inline-block;
    padding: .25rem .75rem;
    border-radius: 20px;
    font-size: .72rem;
    font-weight: 700;
    letter-spacing: .06em;
    text-transform: uppercase;
  }

  .badge-pending {
    background: #fff3cd;
    color: #856404;
  }

  .badge-making {
    background: #cce5ff;
    color: #004085;
  }

  .badge-ready {
    background: var(--success-l);
    color: #155724;
  }

  .badge-served {
    background: var(--primary-pale);
    color: var(--primary-d);
  }

  .badge-cancelled {
    background: var(--danger-l);
    color: var(--danger);
  }

  /* ── INVOICE BADGE ── */
  .invoice-badge {
    background: var(--primary-pale);
    color: var(--primary-d);
    padding: .2rem .65rem;
    border-radius: 7px;
    font-size: .78rem;
    font-family: monospace;
    font-weight: 700;
    white-space: nowrap;
  }

  /* ── TOTAL BOX ── */
  .total-box {
    background: linear-gradient(135deg, var(--primary-d), #3a7a6e);
    border-radius: 14px;
    padding: 1.2rem 1.5rem;
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin: 1.2rem 0;
  }

  .total-box .tbl {
    color: rgba(255, 255, 255, .75);
    font-size: .8rem;
    letter-spacing: .08em;
    text-transform: uppercase;
  }

  .total-box .tamt {
    font-family: 'DM Serif Display', serif;
    font-size: 2rem;
    color: #fff;
  }

  /* ── EMPTY STATE ── */
  .empty-state {
    text-align: center;
    padding: 4rem 1rem;
  }

  .empty-state .ei {
    font-size: 3.5rem;
    opacity: .35;
    margin-bottom: 1rem;
  }

  .empty-state p {
    color: var(--muted);
    font-size: .95rem;
  }

  /* ── LAYOUT ── */
  .container {
    max-width: 1280px;
    margin: 0 auto;
    padding: 0 1.5rem;
  }

  .section {
    padding: 2rem 0;
  }

  /* ── FOOTER ── */
  footer {
    text-align: center;
    padding: 1.2rem 1rem;
    background: var(--brown);
    color: #b0a09a;
    font-size: .8rem;
    margin-top: auto;
  }

  /* ── RESPONSIVE ── */
  @media (max-width: 640px) {
    nav {
      padding: .75rem 1rem;
      gap: .75rem;
    }

    nav a {
      font-size: .7rem;
      padding: .3rem .6rem;
    }

    .page-header {
      padding: 1.5rem 1rem 1.2rem;
    }

    .container {
      padding: 0 1rem;
    }
  }
</style>