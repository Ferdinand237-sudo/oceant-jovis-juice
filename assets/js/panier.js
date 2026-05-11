/**
 * MINI-PANIER O'CÉANT - Jovi's Juice
 * Commande WhatsApp intégrée
 */

class MiniPanier {
    constructor() {
        this.produits = JSON.parse(localStorage.getItem('panier_oceant')) || [];
        this.numeroWhatsApp = '237698638227'; // Numéro sans le +
        this.init();
    }
    
    init() {
        this.renderBullePanier();
        this.renderModalPanier();
        this.attacherEvenements();
    }
    
    // Ajouter un produit au panier
    ajouterProduit(nom, prix, quantite) {
        // Vérifier si le produit existe déjà
        const index = this.produits.findIndex(p => p.nom === nom);
        
        if (index > -1) {
            this.produits[index].qte += 1;
            this.afficherNotification(`${nom} ajouté à nouveau ! (x${this.produits[index].qte})`, 'success');
        } else {
            this.produits.push({
                nom: nom,
                prix: prix,
                quantite: quantite,
                qte: 1
            });
            this.afficherNotification(`${nom} ajouté au panier ! 🛒`, 'success');
        }
        
        this.sauvegarder();
        this.renderBullePanier();
        this.renderModalPanier();
        
        // Animation de la bulle
        this.animerBulle();
    }
    
    // Supprimer un produit du panier
    supprimerProduit(nom) {
        this.produits = this.produits.filter(p => p.nom !== nom);
        this.sauvegarder();
        this.renderBullePanier();
        this.renderModalPanier();
    }
    
    // Modifier la quantité
    modifierQuantite(nom, nouvelleQte) {
        if (nouvelleQte <= 0) {
            this.supprimerProduit(nom);
            return;
        }
        
        const produit = this.produits.find(p => p.nom === nom);
        if (produit) {
            produit.qte = nouvelleQte;
            this.sauvegarder();
            this.renderBullePanier();
            this.renderModalPanier();
        }
    }
    
    // Vider le panier
    viderPanier() {
        if (confirm('Vider complètement votre panier ?')) {
            this.produits = [];
            this.sauvegarder();
            this.renderBullePanier();
            this.renderModalPanier();
            this.fermerModal();
            this.afficherNotification('Panier vidé', 'info');
        }
    }
    
    // Calculer le total
    calculerTotal() {
        return this.produits.reduce((total, p) => {
            const prixNumerique = parseFloat(p.prix.replace(/[^\d]/g, ''));
            return total + (prixNumerique * p.qte);
        }, 0);
    }
    
    // Sauvegarder dans localStorage
    sauvegarder() {
        localStorage.setItem('panier_oceant', JSON.stringify(this.produits));
    }
    
    // Message WhatsApp formaté
    genererMessageWhatsApp() {
        if (this.produits.length === 0) return '';
        
        let message = `🛒 *NOUVELLE COMMANDE - Jovi's Juice* 🧃\n\n`;
        message += `Bonjour l'équipe O'CÉANT ! 👋🏾\n\n`;
        message += `Je souhaite commander les produits suivants :\n\n`;
        
        this.produits.forEach((p, index) => {
            message += `📦 *${index + 1}. ${p.nom}*\n`;
            message += `   Quantité : ${p.qte} x ${p.quantite}\n`;
            message += `   Prix unitaire : ${p.prix}\n`;
            const prixTotal = parseFloat(p.prix.replace(/[^\d]/g, '')) * p.qte;
            message += `   Sous-total : ${prixTotal.toLocaleString()} FCFA\n\n`;
        });
        
        message += `💰 *TOTAL : ${this.calculerTotal().toLocaleString()} FCFA*\n\n`;
        message += `Merci de me confirmer la disponibilité et les modalités de livraison. 🙏🏾\n`;
        message += `Cordialement.`;
        
        return encodeURIComponent(message);
    }
    
    // Ouvrir WhatsApp
    commanderSurWhatsApp() {
        if (this.produits.length === 0) {
            this.afficherNotification('Votre panier est vide ! 😊', 'error');
            return;
        }
        
        const message = this.genererMessageWhatsApp();
        const url = `https://wa.me/${this.numeroWhatsApp}?text=${message}`;
        
        // Ouvrir dans un nouvel onglet
        window.open(url, '_blank');
        
        // Optionnel : vider le panier après commande
        setTimeout(() => {
            if (confirm('Votre commande a été envoyée sur WhatsApp. Voulez-vous vider votre panier ?')) {
                this.viderPanier();
            }
        }, 2000);
    }
    
    // Ouvrir le modal du panier
    ouvrirModal() {
        const modal = document.getElementById('panierModal');
        if (modal) {
            modal.style.display = 'flex';
            setTimeout(() => {
                modal.classList.add('active');
            }, 10);
            document.body.style.overflow = 'hidden';
        }
    }
    
    // Fermer le modal
    fermerModal() {
        const modal = document.getElementById('panierModal');
        if (modal) {
            modal.classList.remove('active');
            setTimeout(() => {
                modal.style.display = 'none';
                document.body.style.overflow = '';
            }, 300);
        }
    }
    
    // Afficher la bulle flottante du panier
    renderBullePanier() {
        let bulle = document.getElementById('panierBulle');
        
        if (!bulle) {
            bulle = document.createElement('div');
            bulle.id = 'panierBulle';
            bulle.className = 'panier-bulle';
            document.body.appendChild(bulle);
        }
        
        const nbProduits = this.produits.reduce((total, p) => total + p.qte, 0);
        const total = this.calculerTotal();
        
        bulle.innerHTML = `
            <div class="panier-bulle-content" onclick="miniPanier.ouvrirModal()">
                <div class="panier-icon">
                    <i class="fas fa-shopping-basket"></i>
                    ${nbProduits > 0 ? `<span class="panier-badge">${nbProduits}</span>` : ''}
                </div>
                ${nbProduits > 0 ? `<span class="panier-total">${total.toLocaleString()} FCFA</span>` : ''}
            </div>
        `;
    }
    
    // Afficher le modal du panier
    renderModalPanier() {
        let modal = document.getElementById('panierModal');
        
        if (!modal) {
            modal = document.createElement('div');
            modal.id = 'panierModal';
            modal.className = 'panier-modal';
            document.body.appendChild(modal);
        }
        
        const nbProduits = this.produits.reduce((total, p) => total + p.qte, 0);
        const total = this.calculerTotal();
        
        modal.innerHTML = `
            <div class="panier-modal-backdrop" onclick="miniPanier.fermerModal()"></div>
            <div class="panier-modal-content">
                <div class="panier-modal-header">
                    <h3>
                        <i class="fas fa-shopping-basket"></i> 
                        Mon Panier 
                        ${nbProduits > 0 ? `<span class="badge-count">${nbProduits} article(s)</span>` : ''}
                    </h3>
                    <button class="panier-close" onclick="miniPanier.fermerModal()">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                
                <div class="panier-modal-body">
                    ${this.produits.length === 0 ? this.renderPanierVide() : this.renderProduitsPanier()}
                </div>
                
                ${this.produits.length > 0 ? `
                    <div class="panier-modal-footer">
                        <div class="panier-total-row">
                            <span>TOTAL</span>
                            <span class="total-price">${total.toLocaleString()} FCFA</span>
                        </div>
                        <div class="panier-actions">
                            <button class="btn-panier-vider" onclick="miniPanier.viderPanier()">
                                <i class="fas fa-trash"></i> Vider
                            </button>
                            <button class="btn-panier-commander" onclick="miniPanier.commanderSurWhatsApp()">
                                <i class="fab fa-whatsapp"></i> Commander sur WhatsApp
                            </button>
                        </div>
                    </div>
                ` : ''}
            </div>
        `;
    }
    
    renderPanierVide() {
        return `
            <div class="panier-vide">
                <i class="fas fa-shopping-basket"></i>
                <h4>Votre panier est vide</h4>
                <p>Ajoutez des produits depuis notre catalogue pour commencer votre commande.</p>
                <button class="btn-panier-parcourir" onclick="miniPanier.fermerModal(); window.location.href='produits.php'">
                    Découvrir nos produits
                </button>
            </div>
        `;
    }
    
    renderProduitsPanier() {
        return `
            <div class="panier-produits-list">
                ${this.produits.map(p => {
                    const prixNumerique = parseFloat(p.prix.replace(/[^\d]/g, ''));
                    const sousTotal = prixNumerique * p.qte;
                    return `
                        <div class="panier-produit-item">
                            <div class="panier-produit-infos">
                                <h4>${p.nom}</h4>
                                <span class="panier-produit-details">${p.qte} x ${p.quantite} - ${p.prix}/unité</span>
                            </div>
                            <div class="panier-produit-actions">
                                <div class="qte-controls">
                                    <button onclick="miniPanier.modifierQuantite('${p.nom}', ${p.qte - 1})" class="qte-btn">-</button>
                                    <span class="qte-value">${p.qte}</span>
                                    <button onclick="miniPanier.modifierQuantite('${p.nom}', ${p.qte + 1})" class="qte-btn">+</button>
                                </div>
                                <span class="panier-produit-prix">${sousTotal.toLocaleString()} FCFA</span>
                                <button onclick="miniPanier.supprimerProduit('${p.nom}')" class="btn-supprimer-produit" title="Retirer">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </div>
                        </div>
                    `;
                }).join('')}
            </div>
        `;
    }
    
    // Notification toast
    afficherNotification(message, type = 'success') {
        // Supprimer les notifications existantes
        const existantes = document.querySelectorAll('.panier-toast');
        existantes.forEach(e => e.remove());
        
        const toast = document.createElement('div');
        toast.className = `panier-toast panier-toast-${type}`;
        toast.innerHTML = `
            <i class="fas ${type === 'success' ? 'fa-check-circle' : type === 'error' ? 'fa-exclamation-circle' : 'fa-info-circle'}"></i>
            <span>${message}</span>
        `;
        
        document.body.appendChild(toast);
        
        // Animation d'entrée
        setTimeout(() => toast.classList.add('show'), 100);
        
        // Disparition automatique
        setTimeout(() => {
            toast.classList.remove('show');
            setTimeout(() => toast.remove(), 300);
        }, 3000);
    }
    
    // Animation de la bulle
    animerBulle() {
        const bulle = document.getElementById('panierBulle');
        if (bulle) {
            bulle.classList.add('bounce');
            setTimeout(() => bulle.classList.remove('bounce'), 500);
        }
    }
    
    // Attacher les événements aux boutons produits
    attacherEvenements() {
        // Déléguer les clics sur les boutons d'ajout au panier
        document.addEventListener('click', (e) => {
            if (e.target.closest('.btn-ajouter-panier')) {
                const btn = e.target.closest('.btn-ajouter-panier');
                const nom = btn.getAttribute('data-nom');
                const prix = btn.getAttribute('data-prix');
                const quantite = btn.getAttribute('data-quantite');
                
                if (nom && prix) {
                    this.ajouterProduit(nom, prix, quantite || 'Unité');
                }
            }
        });
        
        // Fermer le modal avec Escape
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                this.fermerModal();
            }
        });
    }
}

// Initialiser le panier au chargement
let miniPanier;
document.addEventListener('DOMContentLoaded', () => {
    miniPanier = new MiniPanier();
});