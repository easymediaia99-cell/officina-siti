# Chiavi SSH pubbliche delle persone

Un file `<persona>-<computer>.pub` per ogni computer che lavora sui siti, scritto da `configura-computer`. Sono le chiavi **pubbliche**: non sono segreti e possono stare su GitHub. La chiave privata resta solo sul computer (`~/.ssh/officina_ed25519`) e non va mai qui.

- Sito nuovo: in Site Tools → Devs → SSH Keys Manager → Import si importano tutte le chiavi di questa cartella, con il nome del file.
- Persona che va via: si toglie la sua chiave da ogni sito e si cancella il suo file da qui.
