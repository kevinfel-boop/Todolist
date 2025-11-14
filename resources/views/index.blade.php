{{-- <!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TaskManager Pro - Gestionnaire de Tâches</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#3B82F6',
                        secondary: '#1E40AF',
                        success: '#10B981',
                        warning: '#F59E0B',
                        danger: '#EF4444'
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-50 min-h-screen">
    <div class="container mx-auto px-4 py-8 max-w-6xl">
        
        <!-- En-tête de l'application -->
        <header class="text-center mb-12">
            <h1 class="text-4xl font-bold text-gray-800 mb-2">
                <i class="fas fa-tasks text-primary mr-3"></i>
                TaskManager Pro
            </h1>
            <p class="text-gray-600">Gérez vos tâches efficacement</p>
        </header>

        <!-- Cartes de statistiques -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-primary">
                <div class="flex items-center">
                    <div class="bg-blue-100 p-3 rounded-lg">
                        <i class="fas fa-list-check text-primary text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-gray-500">Total des tâches</p>
                        <h3 class="text-2xl font-bold text-gray-800">{{ count($tasks) }}</h3>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-success">
                <div class="flex items-center">
                    <div class="bg-green-100 p-3 rounded-lg">
                        <i class="fas fa-check-circle text-success text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-gray-500">Terminées</p>
                        <h3 class="text-2xl font-bold text-gray-800">
                            {{ collect($tasks)->where('state', 'terminée')->count() }}
                        </h3>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-warning">
                <div class="flex items-center">
                    <div class="bg-yellow-100 p-3 rounded-lg">
                        <i class="fas fa-clock text-warning text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-gray-500">En cours</p>
                        <h3 class="text-2xl font-bold text-gray-800">
                            {{ collect($tasks)->where('state', 'en cours')->count() }}
                        </h3>
                    </div>
                </div>
            </div>
        </div>

        <!-- Contenu principal -->
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
            
            <!-- Section Formulaire -->
            <div class="p-6 border-b border-gray-200">
                <h2 class="text-xl font-semibold text-gray-800 mb-4">
                    <i class="fas fa-plus-circle text-primary mr-2"></i>
                    {{ isset($task) ? 'Modifier la Tâche' : 'Nouvelle Tâche' }}
                </h2>
                
                <!-- Formulaire d'ajout/modification -->
                <form action="{{ isset($task) ? route('task.update', $task->id) : route('task.store') }}" method="POST" class="space-y-4">
                    @csrf
                    @if(isset($task))
                        @method('PUT')
                    @endif
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">
                                Nom de la tâche *
                            </label>
                            <input 
                                type="text" 
                                id="name"
                                name="name"
                                value="{{ isset($task) ? $task->name : old('name') }}"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent transition-all duration-200"
                                placeholder="Ex: Préparer la réunion hebdomadaire"
                                required
                            >
                            @error('name')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div>
                            <label for="state" class="block text-sm font-medium text-gray-700 mb-1">
                                Statut *
                            </label>
                            <select name="state" id="state" required
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                                <option value="0" {{ old('state', isset($task) ? $task->state : '') == 0 ? 'selected' : '' }}>En cours</option>
                                <option value="1" {{ old('state', isset($task) ? $task->state : '') == 1 ? 'selected' : '' }}>Terminé</option>
                                <option value="2" {{ old('state', isset($task) ? $task->state : '') == 2 ? 'selected' : '' }}>Annulé</option>
                            </select>
                        </div>
                    </div>
                    
                    <div>
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-1">
                            Description
                        </label>
                        <textarea 
                            id="description"
                            name="description"
                            rows="3"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent transition-all duration-200"
                            placeholder="Décrivez votre tâche..."
                        >{{ isset($task) ? $task->description : old('description') }}</textarea>
                        @error('description')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div class="flex flex-col sm:flex-row gap-3 pt-2">
                        <button 
                            type="submit"
                            class="flex-1 bg-primary hover:bg-secondary text-white font-semibold py-3 px-6 rounded-lg transition-all duration-200 transform hover:scale-105 focus:ring-4 focus:ring-blue-200 flex items-center justify-center"
                        >
                            <i class="fas {{ isset($task) ? 'fa-edit' : 'fa-plus' }} mr-2"></i>
                            {{ isset($task) ? 'Modifier la Tâche' : 'Ajouter la Tâche' }}
                        </button>
                        
                        @if(isset($task))
                        <a 
                            href="{{ route('task.index') }}"
                            class="bg-gray-500 hover:bg-gray-600 text-white font-semibold py-3 px-6 rounded-lg transition-all duration-200 flex items-center justify-center"
                        >
                            <i class="fas fa-times mr-2"></i>
                            Annuler
                        </a>
                        @endif
                    </div>
                </form>
            </div>

            <!-- Section Liste des Tâches -->
            <div class="p-6">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-xl font-semibold text-gray-800">
                        <i class="fas fa-list-ol text-primary mr-2"></i>
                        Liste des Tâches ({{ count($tasks) }})
                    </h2>
                    
                    <!-- Filtres et recherche -->
                    <div class="flex items-center space-x-4">
                        <div class="relative">
                            <input 
                                type="text" 
                                id="searchTask"
                                placeholder="Rechercher..."
                                class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent"
                            >
                            <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                        </div>
                        
                        <select 
                            id="filterState"
                            class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent"
                        >
                            <option value="all">Tous les états</option>
                            <option value="en cours">En cours</option>
                            <option value="terminée">Terminée</option>
                            <option value="en attente">En attente</option>
                        </select>
                    </div>
                </div>

                <!-- CORRECTION : Structure conditionnelle corrigée -->
                @if($tasks->count() > 0)
                <div class="overflow-x-auto rounded-lg shadow">
                    <table class="min-w-full bg-white">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    ID
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Nom
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Description
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    État
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Actions
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            <!-- Boucle pour afficher chaque tâche -->
                            @foreach ($tasks as $task)
                            <tr class="hover:bg-gray-50 transition-colors duration-150 task-row" 
                                data-name="{{ strtolower($task->name) }}" 
                                data-description="{{ strtolower($task->description) }}"
                                data-state="{{ $task->state }}">
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                    {{ $task->id }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800 font-semibold">
                                    {{ $task->name }}
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600 max-w-xs">
                                    {{ Str::limit($task->description, 50) }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium 
                                        {{ $task->state == 'terminée' ? 'bg-success text-white' : 
                                           ($task->state == 'en cours' ? 'bg-warning text-white' : 
                                           'bg-gray-200 text-gray-800') }}">
                                        <i class="fas 
                                            {{ $task->state == 'terminée' ? 'fa-check-circle' : 
                                               ($task->state == 'en cours' ? 'fa-spinner' : 
                                               'fa-clock') }} mr-1"></i>
                                        {{ ucfirst($task->state) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <div class="flex space-x-2">
                                        <!-- Bouton Modifier -->
                                        <a href="{{ route('task.edit', $task->id) }}" 
                                           class="text-primary hover:text-secondary transition-colors duration-200"
                                           title="Modifier">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        
                                        <!-- Bouton Supprimer -->
                                        <form action="{{ route('task.destroy', $task->id) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    class="text-danger hover:text-red-700 transition-colors duration-200"
                                                    onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette tâche ?')"
                                                    title="Supprimer">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Section informations (remplace la pagination) -->
                <div class="mt-6 bg-gray-50 rounded-lg p-4 border border-gray-200">
                    <div class="flex justify-between items-center">
                        <p class="text-sm text-gray-600">
                            Affichage de <span class="font-semibold">{{ count($tasks) }}</span> 
                            tâche(s) au total
                        </p>
                        
                        @if(count($tasks) > 5)
                        <button onclick="window.scrollTo({top: 0, behavior: 'smooth'})" 
                                class="text-primary hover:text-secondary transition-colors duration-200 flex items-center text-sm">
                            <i class="fas fa-arrow-up mr-2"></i>
                            Haut de page
                        </button>
                        @endif
                    </div>
                </div>

                @else
                <!-- Message quand il n'y a pas de tâches -->
                <div class="text-center py-12">
                    <div class="bg-gray-50 rounded-2xl p-8 max-w-md mx-auto">
                        <i class="fas fa-clipboard-list text-5xl text-gray-300 mb-4"></i>
                        <h3 class="text-lg font-semibold text-gray-700 mb-2">Aucune tâche trouvée</h3>
                        <p class="text-gray-500 mb-4">Commencez par ajouter votre première tâche en utilisant le formulaire ci-dessus.</p>
                    </div>
                </div>
                @endif
                <!-- FIN DE LA STRUCTURE CONDITIONNELLE CORRIGÉE -->

            </div>
        </div>

        <!-- Pied de page -->
        <footer class="text-center mt-8 text-gray-500 text-sm">
            <p>© 2024 TaskManager Pro - Gestion des tâches professionnelles</p>
            <p class="mt-1">Total: {{ count($tasks) }} tâches | 
                Terminées: {{ collect($tasks)->where('state', 'terminée')->count() }} | 
                En cours: {{ collect($tasks)->where('state', 'en cours')->count() }}
            </p>
        </footer>
    </div>

    <!-- Script JavaScript pour la recherche et le filtrage -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('searchTask');
            const filterSelect = document.getElementById('filterState');
            const taskRows = document.querySelectorAll('.task-row');

            // Fonction de recherche et filtrage
            function filterTasks() {
                const searchTerm = searchInput.value.toLowerCase();
                const filterValue = filterSelect.value;

                taskRows.forEach(row => {
                    const name = row.getAttribute('data-name');
                    const description = row.getAttribute('data-description') || '';
                    const state = row.getAttribute('data-state');

                    const matchesSearch = name.includes(searchTerm) || description.includes(searchTerm);
                    const matchesFilter = filterValue === 'all' || state === filterValue;

                    if (matchesSearch && matchesFilter) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });
            }

            // Événements pour la recherche et le filtrage
            searchInput.addEventListener('input', filterTasks);
            filterSelect.addEventListener('change', filterTasks);
        });
    </script>
</body>
</html> --}}


----------------------------------------------------------------

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog Community</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50 min-h-screen">
    <!-- Header -->
    <header class="bg-white shadow-sm border-b">
        <div class="container mx-auto px-4 py-4">
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-2">
                    <i class="fas fa-blog text-blue-600 text-2xl"></i>
                    <h1 class="text-2xl font-bold text-gray-800">Blog Community</h1>
                </div>
                <nav class="flex space-x-6">
                    <a href="#" class="text-gray-600 hover:text-blue-600 transition-colors">Accueil</a>
                    <a href="#" class="text-gray-600 hover:text-blue-600 transition-colors">Articles</a>
                    <a href="#" class="text-gray-600 hover:text-blue-600 transition-colors">À propos</a>
                </nav>
            </div>
        </div>
    </header>

    <main class="container mx-auto px-4 py-8 max-w-4xl">
        <!-- Section Nouveau Post -->
<section class="mb-12">
    <div class="bg-white rounded-xl shadow-md p-6 border border-gray-200">
        <h2 class="text-xl font-semibold text-gray-800 mb-4 flex items-center">
            <i class="fas fa-edit text-blue-600 mr-3"></i>
            Créer un nouveau post
        </h2>
        
        <!-- FORMULAIRE CORRIGÉ -->
        <form action="{{ route('posts.store') }}" method="POST" class="space-y-4">
            @csrf <!-- N'oubliez pas le token CSRF -->
            
            <div>
                <label for="postTitle" class="block text-sm font-medium text-gray-700 mb-2">
                    Titre du post *
                </label>
                <input 
                    type="text" 
                    id="postTitle"
                    name="postTitle"
                    required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200"
                    placeholder="Donnez un titre accrocheur à votre post..."
                >
            </div>
            
            <div>
                <label for="postContent" class="block text-sm font-medium text-gray-700 mb-2">
                    Contenu *
                </label>
                <textarea 
                    id="postContent"
                    name="postContent"
                    rows="6"
                    required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200"
                    placeholder="Partagez vos idées, réflexions ou expériences..."
                ></textarea>
            </div>
            
            <div class="flex justify-end">
                <button 
                    type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-8 rounded-lg transition-all duration-200 transform hover:scale-105 focus:ring-4 focus:ring-blue-200 flex items-center"
                >
                    <i class="fas fa-paper-plane mr-2"></i>
                    Publier le post
                </button>
            </div>
        </form>
    </div>
</section>
        <!-- Liste des Posts -->
        <section class="space-y-8">
            <!-- Post 1 -->
            <article class="bg-white rounded-xl shadow-md overflow-hidden border border-gray-200">
                <!-- En-tête du post -->
                <div class="p-6 border-b border-gray-200">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <h2 class="text-2xl font-bold text-gray-800 mb-2">
                                Les bienfaits de la méditation quotidienne
                            </h2>
                            <div class="flex items-center text-gray-500 text-sm">
                                <i class="fas fa-user-circle mr-2"></i>
                                <span class="font-medium">Marie Dubois</span>
                                <span class="mx-2">•</span>
                                <i class="far fa-clock mr-1"></i>
                                <span>15 Novembre 2024</span>
                            </div>
                        </div>
                        <span class="bg-green-100 text-green-800 text-xs px-3 py-1 rounded-full font-medium">
                            Bien-être
                        </span>
                    </div>
                    
                    <p class="text-gray-700 leading-relaxed">
                        La méditation quotidienne peut transformer votre vie de manière significative. 
                        Après seulement 30 jours de pratique régulière, j'ai constaté une réduction 
                        notable de mon stress et une amélioration de ma concentration. Dans cet article, 
                        je partage mon parcours et les techniques qui m'ont le plus aidé...
                    </p>
                </div>

                <!-- Section commentaires repliée par défaut -->
                <details class="group">
                    <summary class="cursor-pointer p-4 bg-gray-50 hover:bg-gray-100 transition-colors border-t border-gray-200">
                        <div class="flex justify-between items-center">
                            <div class="flex items-center text-gray-700">
                                <i class="fas fa-comments mr-2 text-blue-600"></i>
                                <span class="font-medium">12 commentaires</span>
                            </div>
                            <i class="fas fa-chevron-down text-gray-400 group-open:rotate-180 transition-transform"></i>
                        </div>
                    </summary>

                    <!-- Contenu des commentaires -->
                    <div class="p-6 space-y-6">
                        <!-- Formulaire nouveau commentaire -->
                        <div class="bg-blue-50 rounded-lg p-4 border border-blue-200">
                            <h3 class="text-lg font-semibold text-gray-800 mb-3 flex items-center">
                                <i class="fas fa-reply text-blue-600 mr-2"></i>
                                Ajouter un commentaire
                            </h3>
                            <form action="#" method="POST" class="space-y-3">
                                <div>
                                    <label for="commentAuthor" class="block text-sm font-medium text-gray-700 mb-1">
                                        Votre nom *
                                    </label>
                                    <input 
                                        type="text" 
                                        id="commentAuthor"
                                        name="commentAuthor"
                                        required
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                        placeholder="Comment vous appelez-vous ?"
                                    >
                                </div>
                                <div>
                                    <label for="commentContent" class="block text-sm font-medium text-gray-700 mb-1">
                                        Votre commentaire *
                                    </label>
                                    <textarea 
                                        id="commentContent"
                                        name="commentContent"
                                        rows="3"
                                        required
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                        placeholder="Partagez votre avis..."
                                    ></textarea>
                                </div>
                                <div class="flex justify-end">
                                    <button 
                                        type="submit"
                                        class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-6 rounded-lg transition-colors duration-200 flex items-center"
                                    >
                                        <i class="fas fa-paper-plane mr-2"></i>
                                        Poster le commentaire
                                    </button>
                                </div>
                            </form>
                        </div>

                        <!-- Liste des commentaires existants -->
                        <div class="space-y-4">
                            <!-- Commentaire 1 -->
                            <div class="bg-gray-50 rounded-lg p-4 border border-gray-200">
                                <div class="flex justify-between items-start mb-2">
                                    <div class="flex items-center">
                                        <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center mr-3">
                                            <i class="fas fa-user text-blue-600 text-sm"></i>
                                        </div>
                                        <div>
                                            <span class="font-semibold text-gray-800">Pierre Martin</span>
                                            <span class="text-gray-500 text-sm ml-2">• 14 Nov</span>
                                        </div>
                                    </div>
                                </div>
                                <p class="text-gray-700 ml-11">
                                    Excellent article ! Je pratique la méditation depuis 6 mois maintenant et 
                                    les bienfaits sont incroyables. Merci pour ces conseils supplémentaires.
                                </p>
                            </div>

                            <!-- Commentaire 2 -->
                            <div class="bg-gray-50 rounded-lg p-4 border border-gray-200">
                                <div class="flex justify-between items-start mb-2">
                                    <div class="flex items-center">
                                        <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center mr-3">
                                            <i class="fas fa-user text-green-600 text-sm"></i>
                                        </div>
                                        <div>
                                            <span class="font-semibold text-gray-800">Sophie Leroy</span>
                                            <span class="text-gray-500 text-sm ml-2">• 13 Nov</span>
                                        </div>
                                    </div>
                                </div>
                                <p class="text-gray-700 ml-11">
                                    Quel est le meilleur moment de la journée pour méditer selon vous ? 
                                    J'aimerais commencer mais je ne sais pas quand m'y mettre.
                                </p>
                            </div>

                            <!-- Commentaire 3 -->
                            <div class="bg-gray-50 rounded-lg p-4 border border-gray-200">
                                <div class="flex justify-between items-start mb-2">
                                    <div class="flex items-center">
                                        <div class="w-8 h-8 bg-purple-100 rounded-full flex items-center justify-center mr-3">
                                            <i class="fas fa-user text-purple-600 text-sm"></i>
                                        </div>
                                        <div>
                                            <span class="font-semibold text-gray-800">Thomas Bernard</span>
                                            <span class="text-gray-500 text-sm ml-2">• 12 Nov</span>
                                        </div>
                                    </div>
                                </div>
                                <p class="text-gray-700 ml-11">
                                    J'utilise l'application "Calm" depuis un an et c'est vraiment un bon 
                                    complément à la pratique de la méditation. Je la recommande !
                                </p>
                            </div>
                        </div>
                    </div>
                </details>
            </article>

            <!-- Post 2 -->
            <article class="bg-white rounded-xl shadow-md overflow-hidden border border-gray-200">
                <!-- En-tête du post -->
                <div class="p-6 border-b border-gray-200">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <h2 class="text-2xl font-bold text-gray-800 mb-2">
                                Introduction à l'intelligence artificielle
                            </h2>
                            <div class="flex items-center text-gray-500 text-sm">
                                <i class="fas fa-user-circle mr-2"></i>
                                <span class="font-medium">Jean Tech</span>
                                <span class="mx-2">•</span>
                                <i class="far fa-clock mr-1"></i>
                                <span>10 Novembre 2024</span>
                            </div>
                        </div>
                        <span class="bg-blue-100 text-blue-800 text-xs px-3 py-1 rounded-full font-medium">
                            Technologie
                        </span>
                    </div>
                    
                    <p class="text-gray-700 leading-relaxed">
                        L'intelligence artificielle révolutionne notre façon de vivre et de travailler. 
                        Des assistants vocaux aux voitures autonomes, l'IA est partout. Dans ce post, 
                        je vous propose une introduction simple aux concepts fondamentaux de l'IA 
                        et son impact sur notre société moderne...
                    </p>
                </div>

                <!-- Section commentaires repliée par défaut -->
                <details class="group">
                    <summary class="cursor-pointer p-4 bg-gray-50 hover:bg-gray-100 transition-colors border-t border-gray-200">
                        <div class="flex justify-between items-center">
                            <div class="flex items-center text-gray-700">
                                <i class="fas fa-comments mr-2 text-blue-600"></i>
                                <span class="font-medium">8 commentaires</span>
                            </div>
                            <i class="fas fa-chevron-down text-gray-400 group-open:rotate-180 transition-transform"></i>
                        </div>
                    </summary>

                    <!-- Contenu des commentaires -->
                    <div class="p-6 space-y-6">
                        <!-- Formulaire nouveau commentaire -->
                        <div class="bg-blue-50 rounded-lg p-4 border border-blue-200">
                            <h3 class="text-lg font-semibold text-gray-800 mb-3 flex items-center">
                                <i class="fas fa-reply text-blue-600 mr-2"></i>
                                Ajouter un commentaire
                            </h3>
                            <form action="{{ route('posts.store') }}" method="POST">
                                <div>
                                    <label for="commentAuthor2" class="block text-sm font-medium text-gray-700 mb-1">
                                        Votre nom *
                                    </label>
                                    <input 
                                        type="text" 
                                        id="commentAuthor2"
                                        name="commentAuthor"
                                        required
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                        placeholder="Comment vous appelez-vous ?"
                                    >
                                </div>
                                <div>
                                    <label for="commentContent2" class="block text-sm font-medium text-gray-700 mb-1">
                                        Votre commentaire *
                                    </label>
                                    <textarea 
                                        id="commentContent2"
                                        name="commentContent"
                                        rows="3"
                                        required
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                        placeholder="Partagez votre avis..."
                                    ></textarea>
                                </div>
                                <div class="flex justify-end">
                                    <button 
                                        type="submit"
                                        class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-6 rounded-lg transition-colors duration-200 flex items-center"
                                    >
                                        <i class="fas fa-paper-plane mr-2"></i>
                                        Poster le commentaire
                                    </button>
                                </div>
                            </form>
                        </div>

                        <!-- Liste des commentaires existants -->
                        <div class="space-y-4">
                            <!-- Commentaire 1 -->
                            <div class="bg-gray-50 rounded-lg p-4 border border-gray-200">
                                <div class="flex justify-between items-start mb-2">
                                    <div class="flex items-center">
                                        <div class="w-8 h-8 bg-orange-100 rounded-full flex items-center justify-center mr-3">
                                            <i class="fas fa-user text-orange-600 text-sm"></i>
                                        </div>
                                        <div>
                                            <span class="font-semibold text-gray-800">Alice Dev</span>
                                            <span class="text-gray-500 text-sm ml-2">• 9 Nov</span>
                                        </div>
                                    </div>
                                </div>
                                <p class="text-gray-700 ml-11">
                                    Très bon article d'introduction ! Pour ceux qui veulent approfondir, 
                                    je recommande le cours de Andrew Ng sur le machine learning.
                                </p>
                            </div>

                            <!-- Commentaire 2 -->
                            <div class="bg-gray-50 rounded-lg p-4 border border-gray-200">
                                <div class="flex justify-between items-start mb-2">
                                    <div class="flex items-center">
                                        <div class="w-8 h-8 bg-red-100 rounded-full flex items-center justify-center mr-3">
                                            <i class="fas fa-user text-red-600 text-sm"></i>
                                        </div>
                                        <div>
                                            <span class="font-semibold text-gray-800">Marc AI</span>
                                            <span class="text-gray-500 text-sm ml-2">• 8 Nov</span>
                                        </div>
                                    </div>
                                </div>
                                <p class="text-gray-700 ml-11">
                                    Pensez-vous que l'IA va remplacer les développeurs dans le futur ? 
                                    C'est une question qui me préoccupe en tant que jeune développeur.
                                </p>
                            </div>
                        </div>
                    </div>
                </details>
            </article>

            <!-- Post 3 -->
            <article class="bg-white rounded-xl shadow-md overflow-hidden border border-gray-200">
                <!-- En-tête du post -->
                <div class="p-6 border-b border-gray-200">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <h2 class="text-2xl font-bold text-gray-800 mb-2">
                                Mes recettes healthy pour l'automne
                            </h2>
                            <div class="flex items-center text-gray-500 text-sm">
                                <i class="fas fa-user-circle mr-2"></i>
                                <span class="font-medium">Chef Healthy</span>
                                <span class="mx-2">•</span>
                                <i class="far fa-clock mr-1"></i>
                                <span>5 Novembre 2024</span>
                            </div>
                        </div>
                        <span class="bg-orange-100 text-orange-800 text-xs px-3 py-1 rounded-full font-medium">
                            Cuisine
                        </span>
                    </div>
                    
                    <p class="text-gray-700 leading-relaxed">
                        L'automne arrive avec ses couleurs magnifiques et ses produits de saison délicieux. 
                        Dans cet article, je partage mes 5 recettes préférées pour rester en bonne santé 
                        tout en se faisant plaisir. Soupes, plats réconfortants et desserts sains...
                    </p>
                </div>

                <!-- Section commentaires repliée par défaut -->
                <details class="group">
                    <summary class="cursor-pointer p-4 bg-gray-50 hover:bg-gray-100 transition-colors border-t border-gray-200">
                        <div class="flex justify-between items-center">
                            <div class="flex items-center text-gray-700">
                                <i class="fas fa-comments mr-2 text-blue-600"></i>
                                <span class="font-medium">5 commentaires</span>
                            </div>
                            <i class="fas fa-chevron-down text-gray-400 group-open:rotate-180 transition-transform"></i>
                        </div>
                    </summary>

                    <!-- Contenu des commentaires -->
                    <div class="p-6 space-y-6">
                        <!-- Formulaire nouveau commentaire -->
                        <div class="bg-blue-50 rounded-lg p-4 border border-blue-200">
                            <h3 class="text-lg font-semibold text-gray-800 mb-3 flex items-center">
                                <i class="fas fa-reply text-blue-600 mr-2"></i>
                                Ajouter un commentaire
                            </h3>
                            <form action="#" method="POST" class="space-y-3">
                                <div>
                                    <label for="commentAuthor3" class="block text-sm font-medium text-gray-700 mb-1">
                                        Votre nom *
                                    </label>
                                    <input 
                                        type="text" 
                                        id="commentAuthor3"
                                        name="commentAuthor"
                                        required
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                        placeholder="Comment vous appelez-vous ?"
                                    >
                                </div>
                                <div>
                                    <label for="commentContent3" class="block text-sm font-medium text-gray-700 mb-1">
                                        Votre commentaire *
                                    </label>
                                    <textarea 
                                        id="commentContent3"
                                        name="commentContent"
                                        rows="3"
                                        required
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                        placeholder="Partagez votre avis..."
                                    ></textarea>
                                </div>
                                <div class="flex justify-end">
                                    <button 
                                        type="submit"
                                        class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-6 rounded-lg transition-colors duration-200 flex items-center"
                                    >
                                        <i class="fas fa-paper-plane mr-2"></i>
                                        Poster le commentaire
                                    </button>
                                </div>
                            </form>
                        </div>

                        <!-- Liste des commentaires existants -->
                        <div class="space-y-4">
                            <!-- Commentaire 1 -->
                            <div class="bg-gray-50 rounded-lg p-4 border border-gray-200">
                                <div class="flex justify-between items-start mb-2">
                                    <div class="flex items-center">
                                        <div class="w-8 h-8 bg-yellow-100 rounded-full flex items-center justify-center mr-3">
                                            <i class="fas fa-user text-yellow-600 text-sm"></i>
                                        </div>
                                        <div>
                                            <span class="font-semibold text-gray-800">Food Lover</span>
                                            <span class="text-gray-500 text-sm ml-2">• 4 Nov</span>
                                        </div>
                                    </div>
                                </div>
                                <p class="text-gray-700 ml-11">
                                    J'ai testé la soupe de potimarron, c'était délicieux ! 
                                    Merci pour cette recette simple et savoureuse.
                                </p>
                            </div>
                        </div>
                    </div>
                </details>
            </article>
        </section>
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white mt-12">
        <div class="container mx-auto px-4 py-8">
            <div class="text-center">
                <p class="text-gray-400">© 2024 Blog Community. Tous droits réservés.</p>
                <div class="flex justify-center space-x-6 mt-4">
                    <a href="#" class="text-gray-400 hover:text-white transition-colors">
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a href="#" class="text-gray-400 hover:text-white transition-colors">
                        <i class="fab fa-facebook"></i>
                    </a>
                    <a href="#" class="text-gray-400 hover:text-white transition-colors">
                        <i class="fab fa-instagram"></i>
                    </a>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>
