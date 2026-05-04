import React, { useState } from 'react';

function App() {
  const [email, setEmail] = useState('');
  const [motDePasse, setMotDePasse] = useState('');
  const [erreur, setErreur] = useState('');
  const [utilisateur, setUtilisateur] = useState(null);

  const handleConnexion = async (e) => {
    e.preventDefault();
    setErreur('');

    try {
      const reponse = await fetch(
        '/api/auth.php',
        {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ email, password: motDePasse })
        }
      );
      const data = await reponse.json();

      if (data.succes) {
        localStorage.setItem('token', data.token);
        localStorage.setItem('utilisateur', JSON.stringify(data.utilisateur));
        setUtilisateur(data.utilisateur);
      } else {
        setErreur(data.erreur);
      }
    } catch (err) {
      setErreur('Erreur de connexion au serveur');
    }
  };

  const handleDeconnexion = () => {
    localStorage.removeItem('token');
    localStorage.removeItem('utilisateur');
    setUtilisateur(null);
  };

  if (utilisateur) {
    return (
      <div style={styles.dashboard}>
        <div style={styles.sidebar}>
          <h2 style={styles.logoTexte}>📅 EduSchedule Pro</h2>
          <a href="#" style={styles.lien}>🏠 Tableau de bord</a>
          <a href="#" style={styles.lien}>📆 Emploi du temps</a>
          <a href="#" style={styles.lien}>📷 Pointage QR</a>
          <a href="#" style={styles.lien}>📖 Cahier de texte</a>
          <a href="#" style={styles.lien}>💰 Vacations</a>
          <a href="#" style={styles.lien} onClick={handleDeconnexion}>
            🚪 Déconnexion
          </a>
        </div>

        <div style={styles.contenu}>
          <h1>Tableau de Bord</h1>
          <span style={styles.badge}>
            {utilisateur.role.toUpperCase()}
          </span>
          <p>Connecté en tant que : {utilisateur.email}</p>

          <div style={styles.cartes}>
            <div style={styles.carte}>
              <p style={styles.carteTitre}>Classes</p>
              <p style={styles.carteNombre}>3</p>
            </div>
            <div style={styles.carte}>
              <p style={styles.carteTitre}>Enseignants</p>
              <p style={styles.carteNombre}>5</p>
            </div>
            <div style={styles.carte}>
              <p style={styles.carteTitre}>Matières</p>
              <p style={styles.carteNombre}>5</p>
            </div>
            <div style={styles.carte}>
              <p style={styles.carteTitre}>Séances aujourd'hui</p>
              <p style={styles.carteNombre}>0</p>
            </div>
          </div>
        </div>
      </div>
    );
  }

  return (
    <div style={styles.loginContainer}>
      <div style={styles.loginCarte}>
        <h1 style={styles.loginTitre}>📅 EduSchedule Pro</h1>
        <p style={styles.loginSousTitre}>Système de Gestion Pédagogique</p>
        <p style={styles.loginEcole}>ISGE — Année 2025-2026</p>

        {erreur && <p style={styles.erreur}>{erreur}</p>}

        <form onSubmit={handleConnexion}>
          <div style={styles.champ}>
            <label>Adresse Email</label>
            <input
              type="email"
              style={styles.input}
              placeholder="votre@email.com"
              value={email}
              onChange={(e) => setEmail(e.target.value)}
              required
            />
          </div>
          <div style={styles.champ}>
            <label>Mot de passe</label>
            <input
              type="password"
              style={styles.input}
              placeholder="••••••••"
              value={motDePasse}
              onChange={(e) => setMotDePasse(e.target.value)}
              required
            />
          </div>
          <button type="submit" style={styles.bouton}>
            Se connecter
          </button>
        </form>
      </div>
    </div>
  );
}

const styles = {
  loginContainer: {
    backgroundColor: '#f0f2f5',
    minHeight: '100vh',
    display: 'flex',
    justifyContent: 'center',
    alignItems: 'center',
  },
  loginCarte: {
    backgroundColor: 'white',
    borderRadius: '15px',
    padding: '40px',
    width: '400px',
    boxShadow: '0 4px 20px rgba(0,0,0,0.1)',
    textAlign: 'center',
  },
  loginTitre: { color: '#0d6efd', fontSize: '24px' },
  loginSousTitre: { color: '#6c757d', fontSize: '14px' },
  loginEcole: { color: '#999', fontSize: '12px' },
  erreur: {
    backgroundColor: '#f8d7da',
    color: '#842029',
    padding: '10px',
    borderRadius: '5px',
  },
  champ: { textAlign: 'left', marginBottom: '15px' },
  input: {
    width: '100%',
    padding: '10px',
    borderRadius: '5px',
    border: '1px solid #dee2e6',
    fontSize: '14px',
    boxSizing: 'border-box',
  },
  bouton: {
    width: '100%',
    padding: '12px',
    backgroundColor: '#0d6efd',
    color: 'white',
    border: 'none',
    borderRadius: '5px',
    fontSize: '16px',
    cursor: 'pointer',
  },
  dashboard: { display: 'flex', minHeight: '100vh' },
  sidebar: {
    backgroundColor: '#0d6efd',
    width: '220px',
    padding: '20px',
    color: 'white',
  },
  logoTexte: { fontSize: '16px', marginBottom: '30px' },
  lien: {
    color: 'white',
    textDecoration: 'none',
    display: 'block',
    padding: '10px',
    borderRadius: '8px',
    marginBottom: '5px',
  },
  contenu: { flex: 1, padding: '30px', backgroundColor: '#f0f2f5' },
  badge: {
    backgroundColor: '#0d6efd',
    color: 'white',
    padding: '5px 10px',
    borderRadius: '5px',
    fontSize: '12px',
  },
  cartes: { display: 'flex', gap: '20px', marginTop: '20px' },
  carte: {
    backgroundColor: 'white',
    borderRadius: '10px',
    padding: '20px',
    flex: 1,
    boxShadow: '0 2px 10px rgba(0,0,0,0.08)',
  },
  carteTitre: { color: '#6c757d', fontSize: '14px' },
  carteNombre: { color: '#0d6efd', fontSize: '32px', fontWeight: 'bold' },
};

export default App;