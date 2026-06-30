// Musify - Rede Social de Música
// JavaScript para interações dinâmicas

document.addEventListener('DOMContentLoaded', function() {
    // Inicialização da aplicação
    initSearch();
    initFollowButtons();
    initLikeButtons();
    initPlayButtons();
    initNavigation();
    initPlayerControls();
    initMobileMenu();
    initFilterSelects();
});

// Sistema de Busca
function initSearch() {
    const searchInput = document.getElementById('searchInput');
    const searchBtn = document.querySelector('.search-btn');
    
    if (searchInput) {
        // Busca ao pressionar Enter
        searchInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                performSearch(this.value);
            }
        });
        
        // Busca em tempo real (debounce)
        let searchTimeout;
        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                if (this.value.length > 2) {
                    performSearch(this.value);
                }
            }, 300);
        });
    }
    
    if (searchBtn) {
        searchBtn.addEventListener('click', function() {
            if (searchInput) {
                performSearch(searchInput.value);
            }
        });
    }
}

function performSearch(query) {
    console.log('Buscando:', query);
    
    // Simulação de busca - em produção, isso faria uma requisição API
    const feedPosts = document.querySelectorAll('.feed-post');
    const discoverCards = document.querySelectorAll('.discover-card');
    const artistCards = document.querySelectorAll('.artist-card');
    
    const searchTerm = query.toLowerCase();
    
    // Filtrar posts do feed
    feedPosts.forEach(post => {
        const text = post.textContent.toLowerCase();
        if (text.includes(searchTerm)) {
            post.style.display = 'block';
            post.style.animation = 'fadeIn 0.3s ease forwards';
        } else {
            post.style.display = 'none';
        }
    });
    
    // Filtrar cards de descoberta
    discoverCards.forEach(card => {
        const text = card.textContent.toLowerCase();
        if (text.includes(searchTerm)) {
            card.style.display = 'block';
            card.style.animation = 'fadeIn 0.3s ease forwards';
        } else {
            card.style.display = 'none';
        }
    });
    
    // Filtrar artistas
    artistCards.forEach(card => {
        const text = card.textContent.toLowerCase();
        if (text.includes(searchTerm)) {
            card.style.display = 'block';
            card.style.animation = 'fadeIn 0.3s ease forwards';
        } else {
            card.style.display = 'none';
        }
    });
    
    // Mostrar notificação de busca
    showNotification(`Buscando por "${query}"...`);
}

// Botões de Seguir/Deixar de Seguir
function initFollowButtons() {
    const followButtons = document.querySelectorAll('.follow-btn');
    
    followButtons.forEach(button => {
        button.addEventListener('click', function() {
            const isFollowing = this.classList.contains('following');
            
            if (isFollowing) {
                // Deixar de seguir
                this.classList.remove('following');
                this.innerHTML = '<i class="fas fa-plus"></i> Seguir';
                showNotification('Você deixou de seguir este artista');
            } else {
                // Seguir
                this.classList.add('following');
                this.innerHTML = '<i class="fas fa-check"></i> Seguindo';
                showNotification('Você agora está seguindo este artista!');
            }
        });
    });
}

// Botões de Curtir
function initLikeButtons() {
    const likeButtons = document.querySelectorAll('.like-btn, .track-like');
    
    likeButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.stopPropagation();
            this.classList.toggle('liked');
            
            const icon = this.querySelector('i');
            if (icon) {
                if (this.classList.contains('liked')) {
                    icon.classList.remove('far');
                    icon.classList.add('fas');
                    showNotification('Música curtida! ❤️');
                } else {
                    icon.classList.remove('fas');
                    icon.classList.add('far');
                }
            }
        });
    });
}

// Botões de Reprodução
function initPlayButtons() {
    const playButtons = document.querySelectorAll('.play-btn, .discover-play, .playlist-play, .track-play');
    
    playButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.stopPropagation();
            
            // Alternar ícone play/pause
            const icon = this.querySelector('i');
            if (icon) {
                if (icon.classList.contains('fa-play')) {
                    icon.classList.remove('fa-play');
                    icon.classList.add('fa-pause');
                    
                    // Atualizar player bar
                    updatePlayerBar(this);
                } else {
                    icon.classList.remove('fa-pause');
                    icon.classList.add('fa-play');
                }
            }
        });
    });
}

function updatePlayerBar(playButton) {
    // Encontrar informações da música mais próxima
    const musicCard = playButton.closest('.music-card, .discover-card, .playlist-card, .track-item');
    
    if (musicCard) {
        let title, artist, image;
        
        if (musicCard.classList.contains('music-card')) {
            title = musicCard.querySelector('.music-info h5')?.textContent;
            artist = musicCard.querySelector('.music-info p')?.textContent.split('•')[0];
            image = musicCard.querySelector('.album-cover')?.src;
        } else if (musicCard.classList.contains('discover-card')) {
            title = musicCard.querySelector('.discover-info h5')?.textContent;
            artist = musicCard.querySelector('.discover-info p')?.textContent;
            image = musicCard.querySelector('img')?.src;
        } else if (musicCard.classList.contains('track-item')) {
            title = musicCard.querySelector('.track-info h5')?.textContent;
            artist = musicCard.querySelector('.track-info p')?.textContent;
            image = musicCard.querySelector('img')?.src;
        } else if (musicCard.classList.contains('playlist-card')) {
            title = musicCard.querySelector('.playlist-info h5')?.textContent;
            artist = 'Playlist';
            image = musicCard.querySelector('img')?.src;
        }
        
        // Atualizar player bar
        const nowPlayingImg = document.querySelector('.now-playing');
        const trackTitle = document.querySelector('.track-details h5');
        const trackArtist = document.querySelector('.track-details p');
        
        if (nowPlayingImg && image) nowPlayingImg.src = image;
        if (trackTitle && title) trackTitle.textContent = title;
        if (trackArtist && artist) trackArtist.textContent = artist.trim();
        
        // Atualizar botão principal do player
        const mainPlayBtn = document.querySelector('.play-pause-btn i');
        if (mainPlayBtn) {
            mainPlayBtn.classList.remove('fa-play');
            mainPlayBtn.classList.add('fa-pause');
        }
    }
}

// Navegação entre seções
function initNavigation() {
    const navLinks = document.querySelectorAll('.nav-link, .sidebar-link');
    const sections = document.querySelectorAll('section[id]');
    
    navLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            // Remover classe active de todos os links
            navLinks.forEach(l => l.classList.remove('active'));
            
            // Adicionar classe active ao link clicado
            this.classList.add('active');
            
            // Obter o alvo da navegação
            const targetId = this.getAttribute('href');
            
            if (targetId && targetId.startsWith('#')) {
                e.preventDefault();
                const targetSection = document.querySelector(targetId);
                
                if (targetSection) {
                    // Scroll suave até a seção
                    targetSection.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                    
                    // Esconder/mostrar seções (opcional, para SPA)
                    // sections.forEach(section => {
                    //     section.style.display = section.id === targetId.substring(1) ? 'block' : 'none';
                    // });
                }
            }
        });
    });
    
    // Highlight na navegação baseado no scroll
    window.addEventListener('scroll', () => {
        let current = '';
        
        sections.forEach(section => {
            const sectionTop = section.offsetTop;
            const sectionHeight = section.clientHeight;
            
            if (pageYOffset >= sectionTop - 200) {
                current = section.getAttribute('id');
            }
        });
        
        navLinks.forEach(link => {
            link.classList.remove('active');
            if (link.getAttribute('href') === `#${current}`) {
                link.classList.add('active');
            }
        });
    });
}

// Controles do Player
function initPlayerControls() {
    const playPauseBtn = document.querySelector('.play-pause-btn');
    const prevBtn = document.querySelector('.prev-btn');
    const nextBtn = document.querySelector('.next-btn');
    const shuffleBtn = document.querySelector('.shuffle-btn');
    const repeatBtn = document.querySelector('.repeat-btn');
    const progressBar = document.querySelector('.progress-bar');
    const volumeSlider = document.querySelector('.volume-slider');
    
    let isPlaying = false;
    let isShuffle = false;
    let isRepeat = false;
    
    if (playPauseBtn) {
        playPauseBtn.addEventListener('click', function() {
            const icon = this.querySelector('i');
            isPlaying = !isPlaying;
            
            if (isPlaying) {
                icon.classList.remove('fa-play');
                icon.classList.add('fa-pause');
                startProgressSimulation();
            } else {
                icon.classList.remove('fa-pause');
                icon.classList.add('fa-play');
                stopProgressSimulation();
            }
        });
    }
    
    if (prevBtn) {
        prevBtn.addEventListener('click', function() {
            showNotification('Música anterior');
            resetProgress();
        });
    }
    
    if (nextBtn) {
        nextBtn.addEventListener('click', function() {
            showNotification('Próxima música');
            resetProgress();
        });
    }
    
    if (shuffleBtn) {
        shuffleBtn.addEventListener('click', function() {
            isShuffle = !isShuffle;
            this.style.color = isShuffle ? '#1db954' : '';
            showNotification(isShuffle ? 'Shuffle ativado' : 'Shuffle desativado');
        });
    }
    
    if (repeatBtn) {
        repeatBtn.addEventListener('click', function() {
            isRepeat = !isRepeat;
            this.style.color = isRepeat ? '#1db954' : '';
            showNotification(isRepeat ? 'Repetição ativada' : 'Repetição desativada');
        });
    }
    
    // Barra de progresso clicável
    if (progressBar) {
        progressBar.addEventListener('click', function(e) {
            const rect = this.getBoundingClientRect();
            const percent = ((e.clientX - rect.left) / rect.width) * 100;
            const progress = this.querySelector('.progress');
            
            if (progress) {
                progress.style.width = percent + '%';
            }
            
            // Atualizar tempo atual
            const totalTime = 200; // 3:20 em segundos
            const currentTime = Math.floor((percent / 100) * totalTime);
            updateTimeDisplay(currentTime);
        });
    }
    
    // Controle de volume
    if (volumeSlider) {
        volumeSlider.addEventListener('click', function(e) {
            const rect = this.getBoundingClientRect();
            const percent = ((e.clientX - rect.left) / rect.width) * 100;
            const volumeBar = this.querySelector('.volume-bar');
            
            if (volumeBar) {
                volumeBar.style.width = percent + '%';
            }
            
            showNotification(`Volume: ${Math.round(percent)}%`);
        });
    }
}

let progressInterval;

function startProgressSimulation() {
    const progress = document.querySelector('.progress');
    const currentTimeEl = document.querySelector('.current-time');
    let currentPercent = parseFloat(progress?.style.width) || 0;
    let currentSeconds = 83; // 1:23
    
    progressInterval = setInterval(() => {
        currentPercent += 0.1;
        currentSeconds++;
        
        if (progress) {
            progress.style.width = Math.min(currentPercent, 100) + '%';
        }
        
        if (currentTimeEl) {
            updateTimeDisplay(currentSeconds);
        }
        
        if (currentPercent >= 100) {
            clearInterval(progressInterval);
        }
    }, 100);
}

function stopProgressSimulation() {
    clearInterval(progressInterval);
}

function resetProgress() {
    const progress = document.querySelector('.progress');
    const currentTimeEl = document.querySelector('.current-time');
    
    if (progress) {
        progress.style.width = '0%';
    }
    
    if (currentTimeEl) {
        currentTimeEl.textContent = '0:00';
    }
    
    clearInterval(progressInterval);
}

function updateTimeDisplay(seconds) {
    const currentTimeEl = document.querySelector('.current-time');
    if (!currentTimeEl) return;
    
    const mins = Math.floor(seconds / 60);
    const secs = seconds % 60;
    currentTimeEl.textContent = `${mins}:${secs.toString().padStart(2, '0')}`;
}

// Menu Mobile
function initMobileMenu() {
    const mobileMenuBtn = document.querySelector('.mobile-menu-btn');
    const navMenu = document.querySelector('.nav-menu');
    
    if (mobileMenuBtn && navMenu) {
        mobileMenuBtn.addEventListener('click', function() {
            navMenu.classList.toggle('active');
            
            // Toggle menu display
            if (navMenu.style.display === 'flex') {
                navMenu.style.display = 'none';
            } else {
                navMenu.style.display = 'flex';
                navMenu.style.flexDirection = 'column';
                navMenu.style.position = 'absolute';
                navMenu.style.top = '100%';
                navMenu.style.left = '0';
                navMenu.style.right = '0';
                navMenu.style.backgroundColor = 'rgba(0, 0, 0, 0.95)';
                navMenu.style.padding = '20px';
                navMenu.style.zIndex = '999';
            }
        });
    }
}

// Filtros das Seções
function initFilterSelects() {
    const filterSelects = document.querySelectorAll('.filter-select');
    
    filterSelects.forEach(select => {
        select.addEventListener('change', function() {
            const value = this.value;
            const section = this.closest('section');
            
            showNotification(`Filtrando por: ${this.options[this.selectedIndex].text}`);
            
            // Aqui você implementaria a lógica de filtragem real
            console.log('Filtro aplicado:', value, 'na seção:', section?.id);
        });
    });
}

// Sistema de Notificações
function showNotification(message) {
    // Remover notificação existente
    const existingNotification = document.querySelector('.notification-toast');
    if (existingNotification) {
        existingNotification.remove();
    }
    
    // Criar nova notificação
    const notification = document.createElement('div');
    notification.className = 'notification-toast';
    notification.innerHTML = `
        <i class="fas fa-info-circle"></i>
        <span>${message}</span>
    `;
    
    // Estilos da notificação
    notification.style.cssText = `
        position: fixed;
        bottom: 100px;
        right: 20px;
        background-color: #282828;
        color: white;
        padding: 15px 25px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        gap: 10px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
        z-index: 2000;
        animation: slideIn 0.3s ease forwards;
        font-size: 14px;
    `;
    
    // Adicionar animação CSS
    const style = document.createElement('style');
    style.textContent = `
        @keyframes slideIn {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
        @keyframes slideOut {
            from {
                transform: translateX(0);
                opacity: 1;
            }
            to {
                transform: translateX(100%);
                opacity: 0;
            }
        }
    `;
    document.head.appendChild(style);
    
    document.body.appendChild(notification);
    
    // Remover após 3 segundos
    setTimeout(() => {
        notification.style.animation = 'slideOut 0.3s ease forwards';
        setTimeout(() => {
            notification.remove();
        }, 300);
    }, 3000);
}

// Criar Playlist
const createPlaylistBtn = document.querySelector('.create-playlist-btn');
if (createPlaylistBtn) {
    createPlaylistBtn.addEventListener('click', function() {
        const playlistName = prompt('Nome da nova playlist:');
        
        if (playlistName) {
            showNotification(`Playlist "${playlistName}" criada com sucesso!`);
            
            // Aqui você adicionaria a nova playlist à interface
            console.log('Nova playlist:', playlistName);
        }
    });
}

// Compartilhar Perfil
const shareProfileBtn = document.querySelector('.share-profile-btn');
if (shareProfileBtn) {
    shareProfileBtn.addEventListener('click', function() {
        // Copiar link do perfil para área de transferência
        const profileUrl = window.location.href;
        
        navigator.clipboard.writeText(profileUrl).then(() => {
            showNotification('Link do perfil copiado!');
        }).catch(() => {
            showNotification('Não foi possível copiar o link');
        });
    });
}

// Editar Perfil
const editProfileBtn = document.querySelector('.edit-profile-btn');
if (editProfileBtn) {
    editProfileBtn.addEventListener('click', function() {
        showNotification('Funcionalidade de edição em desenvolvimento');
        console.log('Editar perfil');
    });
}

// Tabs do Perfil
const tabBtns = document.querySelectorAll('.tab-btn');
if (tabBtns.length > 0) {
    tabBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            // Remover active de todos os botões
            tabBtns.forEach(b => b.classList.remove('active'));
            
            // Adicionar active ao botão clicado
            this.classList.add('active');
            
            // Aqui você implementaria a troca de conteúdo das tabs
            showNotification(`Mostrando: ${this.textContent}`);
        });
    });
}

// Share buttons
const shareButtons = document.querySelectorAll('.share-btn');
shareButtons.forEach(btn => {
    btn.addEventListener('click', function(e) {
        e.stopPropagation();
        
        // Simular compartilhamento
        if (navigator.share) {
            navigator.share({
                title: 'Compartilhar música',
                text: 'Confira essa música incrível!',
                url: window.location.href
            }).catch(console.error);
        } else {
            showNotification('Link copiado para compartilhar!');
        }
    });
});

// Interatividade nas estatísticas dos posts
const postStats = document.querySelectorAll('.post-stats span');
postStats.forEach(stat => {
    stat.addEventListener('click', function() {
        const icon = this.querySelector('i');
        
        if (icon && icon.classList.contains('fa-heart')) {
            this.style.color = '#ff4757';
            showNotification('Post curtido!');
        }
    });
});

console.log('🎵 Musify - Rede Social de Música carregada com sucesso!');
