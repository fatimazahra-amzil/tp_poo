# Réponses au TP POO PHP

## Partie 0

### 0.1

Le second objet $v2 utilise les mêmes méthodes que $v1, mais ses propriétés ont leurs propres valeurs.

### 0.2

La propriété $couleur et la méthode setCouleur() ont été ajoutées. La méthode afficher() affiche maintenant aussi la couleur.

### 0.3

Les objets $v1 et $v2 ne partagent pas la même valeur de $marque. Chaque objet possède ses propres propriétés. Modifier $v1 ne modifie pas $v2.

## Partie 1

### 1.1

echo $p->cin provoque une erreur, car cin est privé.

echo $p->dateNaissance provoque aussi une erreur, car dateNaissance est privé.

echo $p->getAge() provoque une erreur, car getAge() est privé.

Les trois éléments restent accessibles à l'intérieur de la classe.

### 1.2

Le cin est une donnée personnelle. Si elle est publique, chaque partie du programme peut la lire ou la modifier sans contrôle. Cela peut créer des erreurs ou des risques pour la vie privée.

### 1.3

Une méthode privée n'est pas inutile. Elle peut être utilisée par une autre méthode publique ou une autre méthode privée de la même classe. Par exemple, getAge() peut être utilisée dans __toString().

### 1.4

Avec protected, le comportement depuis l'extérieur ne change pas. cin reste interdit depuis l'extérieur. Cependant, une classe fille peut maintenant lire ou modifier cin.

## Partie 2

### 2.1.a

Avec new Voiture("Noire"), la couleur est noire et la vitesse reste à 0.

Avec new Voiture(120), PHP utilise normalement une conversion si le fichier n'est pas en mode strict. Mais cette écriture n'est pas claire, car le premier paramètre doit être une chaîne.

### 2.1.b

La promotion de propriétés écrit les attributs et leur initialisation directement dans la signature du constructeur. Le code est plus court et plus facile à lire.

### 2.2.a

PHP n'autorise qu'un seul constructeur nommé __construct(). Deux méthodes avec le même nom produisent une erreur de redéclaration ou un comportement incorrect.

### 2.2.b

On utilise un seul constructeur avec des valeurs par défaut :

php
public function __construct(string $nom = "", string $prenom = "")


### 2.3.a

Les messages sont affichés dans cet ordre :

1. Voiture créée.
2. Voiture détruite.
3. Fin du script.

### 2.3.b

Sans unset(), le destructeur est appelé à la fin du script. Le message « Voiture détruite » est donc affiché après les autres instructions du script.

### 2.3.c

Les objets sont généralement détruits dans l'ordre inverse de leur création. Les destructeurs peuvent aussi être appelés à la fin du script pour chaque objet encore actif.

### 2.3.d

Le destructeur utilise __CLASS__ pour afficher le nom de la classe. Il est appelé à la fin de la vie de l'objet ou après unset().

## Partie 3

### 3.1

__set() est appelé quand on écrit dans une propriété privée ou inexistante.

__get() est appelé quand on lit une propriété privée ou inexistante.

__isset() est appelé avec isset() ou empty().

__unset() est appelé avec unset().

### 3.2

Sans __set, écrire dans une propriété privée depuis l'extérieur produit une erreur.

Avec __set, PHP appelle la méthode magique. La méthode peut accepter ou refuser la modification.

### 3.3

__set() peut casser l'encapsulation si elle autorise toutes les modifications. Il faut vérifier le nom de la propriété et contrôler la valeur avant de l'affecter.

### 3.4

Le nom ne doit pas être vide. Il doit contenir au moins deux caractères. Sinon, le code lance InvalidArgumentException.

## Partie 4

### 4.1

getAge() est privée, mais __toString() appartient aussi à la classe Personne. Une méthode privée peut être appelée par une autre méthode du même objet.

### 4.2

Si __toString() a le type de retour string et retourne un entier, PHP produit une erreur de type. __toString() doit toujours retourner une chaîne de caractères.

### 4.3

__toString() est pratique parce qu'il permet d'afficher un objet directement avec echo ou dans une chaîne. Il évite d'appeler getName() ou une autre méthode à chaque affichage.

## Partie 5

### 5.1

La chaîne sérialisée contient le nom et l'âge. Le mot de passe n'apparaît pas avec __serialize().

### 5.2

Sans __serialize(), toutes les propriétés visibles peuvent être ajoutées à la chaîne de sérialisation, y compris le mot de passe privé. Cela représente un risque de divulgation.

### 5.3

Après unserialize(), $motDePasse est réinitialisé à une chaîne vide. Dans une vraie application, il faudrait demander une nouvelle connexion ou récupérer uniquement un mot de passe chiffré depuis une source sécurisée.

### 5.4

Il ne faut jamais appeler unserialize() sur une donnée venant d'un utilisateur. Cette donnée peut être modifiée pour créer des objets dangereux. Cela peut produire une attaque appelée PHP Object Injection.

Pour échanger des données, il est préférable d'utiliser json_encode() et json_decode().

## Partie 6

### 6.1.a

La classe Chat hérite de Animal avec extends. Elle possède donc la méthode manger() et sa propre méthode miauler().

### 6.1.b

On ne peut pas appeler $c->miauler() sur un objet Chien, car miauler() appartient à Chat. Le chien ne possède pas cette méthode.

### 6.2.a

Si l'appel parent::__construct($nom) est supprimé, le constructeur du parent n'est pas exécuté. La propriété protégée peut rester vide ou ne pas être initialisée.

### 6.2.b

Une propriété $nom protégée est accessible dans les classes filles. Elle reste toujours privée pour le reste du programme extérieur.

### 6.3.a

La redéfinition de afficher() est interdite avec final.

La création de SousOutil est interdite avec final class Outil.

La modification de $p->reference est interdite, car la propriété est readonly.

### 6.3.b

readonly est utile pour un identifiant ou une date de création. Ces valeurs ne devraient pas changer après la création de l'objet.

final est utile pour une méthode importante qui ne doit pas être modifiée par une classe fille.

### 6.4.a

Dans Etudiant, $this->getAge() fonctionne si getAge() est protected. Elle ne fonctionne pas si getAge() reste private dans Personne.

### 6.4.b

dateNaissance est privé dans Personne. Une classe fille ne peut pas accéder directement aux propriétés privées de la classe mère. Il faut utiliser protected ou une méthode publique/protégée.

### 6.4.c

Avec parent::__toString(), on garde les informations écrites dans Personne. On ajoute seulement le CNE dans Etudiant. Cela évite de recopier le code et facilite les modifications.

## Partie 7

### 7.1

L'expression $this->montant 1 * $this->interet / 100 contient une erreur de syntaxe. Il manque l'opérateur et les parenthèses sont incorrectes.

### 7.2

Après un an, le nouveau montant est :

text
montant = montant * (1 + taux / 100)


### 7.3

Le constructeur contient d'abord l'intérêt puis le montant initial. L'énoncé demande d'abord le montant initial puis l'intérêt. Cet ordre peut créer une confusion lors des appels.

### 7.4

Le code corrigé utilise les paramètres dans cet ordre : montant initial puis intérêt.

Après 10 ans, les montants sont environ :

- Compte 1 : 400 DH à 10 % pendant 10 ans, environ 1 037,50 DH.
- Compte 2 : 2 500 DH à 5 % pendant 10 ans, environ 4 072,24 DH.

## Questions de synthèse

### 1. Différence entre classe et objet

Une classe est un modèle qui décrit des propriétés et des méthodes. Un objet est une instance créée à partir de cette classe.

### 2. Trois avantages de la POO

- Le code peut être organisé en classes faciles à comprendre.
- Les propriétés peuvent être protégées avec l'encapsulation.
- Une classe fille peut réutiliser une partie du code d'une autre classe.

### 3. Pourquoi utiliser private ou protected

Cela protège les données internes de l'objet. On peut contrôler les lectures et les modifications avec des méthodes.

### 4. Différence entre private et protected

Une propriété ou une méthode private est accessible uniquement dans sa propre classe.

Une propriété ou une méthode protected est accessible dans sa propre classe et dans ses classes filles.

### 5. Visibilité des méthodes magiques

Une méthode magique doit généralement être déclarée public. Cette règle s'applique aux méthodes demandées dans ce TP. Certaines méthodes comme __construct() peuvent avoir une autre visibilité dans des cas particuliers, mais ce n'est pas demandé ici.
