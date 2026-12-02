-- Compteur de clics du site (2 décembre 2026). DÉJÀ EXÉCUTÉ le 2 décembre 2026 (oui de Houssam : « Oui, lance »).
-- Accord de principe de Houssam sur le compteur : 2 décembre 2026 (relayé par la session de pilotage).
--
-- Ce qui est stocké : pour chaque jour (heure de Casablanca) et chaque type de clic, un simple total.
-- Aucune donnée personnelle : ni adresse IP, ni appareil, ni nom, ni numéro, ni contenu de commande.
--   whatsapp : clic sur un lien WhatsApp du site (« Commander sur WhatsApp », bouton « Commander » du bas d'écran,
--              « WhatsApp » de la rubrique Commander, contact, pied de page)
--   commande : clic sur « Envoyer sur WhatsApp » dans le panier, avec au moins un plat (commande composée sur le site)
--
-- Le site n'écrit qu'en appelant la fonction compter_clic ; la table elle-même reste fermée au public (RLS sans règle).

create table if not exists public.clics (
  jour date not null,
  type text not null check (type in ('whatsapp', 'commande')),
  n    integer not null default 0,
  primary key (jour, type)
);

alter table public.clics enable row level security;
-- Aucune règle (policy) : le public ne peut ni lire ni écrire directement dans la table.

create or replace function public.compter_clic(t text)
returns void
language sql
security definer
set search_path = public
as $$
  insert into public.clics (jour, type, n)
  select (now() at time zone 'Africa/Casablanca')::date, t, 1
  where t in ('whatsapp', 'commande')
  on conflict (jour, type) do update set n = public.clics.n + 1;
$$;

revoke all on function public.compter_clic(text) from public;
grant execute on function public.compter_clic(text) to anon, authenticated;

-- Relevé du matin (lecture seule, par l'agent Site web) :
--   select jour, type, n from public.clics where jour >= current_date - 7 order by jour, type;
--
-- Retour arrière (si Houssam le demande) :
--   drop function if exists public.compter_clic(text);
--   drop table if exists public.clics;
