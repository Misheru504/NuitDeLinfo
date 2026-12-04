class Mascotte {
    constructor(element) {
        this.element = element;

        this.config = {
            dialogues: element.dataset.dialogue,
            position: element.dataset.position || "right",
        };

        this.dialogues = {};
        this.currentDialogue = null;
        this.storageKey = "komi-lowered";
        this.lowered = this.loadLowered();

        this.init();
    }

    async init() {
        const response = await fetch(this.config.dialogues);

        if (!response.ok) {
            console.error("Impossible de charger les dialogues.");
            return;
        }

        this.dialogues = await response.json();

        this.render();

        this.showDialogue(this.dialogues.start);
    }

    render() {
        this.element.innerHTML = `
            <div class="mascotte-container ${this.config.position}${this.lowered ? " lowered" : ""}">

                <div class="mascotte-window">
                    <div class="mascotte-text"></div>

                    <div class="mascotte-choices"></div>
                </div>

                <div class="mascotte-perso">
                    <button class="mascotte-toggle" type="button"></button>

                    <img class="mascotte-character"
                         src="mascotte/assets/sprites/idle.png"
                         alt="Komi, la mascotte">
                </div>

            </div>
        `;

        this.window = this.element.querySelector(".mascotte-window");
        this.character = this.element.querySelector(".mascotte-character");
        this.text = this.element.querySelector(".mascotte-text");
        this.choices = this.element.querySelector(".mascotte-choices");
        this.container = this.element.querySelector(".mascotte-container");
        this.toggleButton = this.element.querySelector(".mascotte-toggle");

        this.toggleButton.addEventListener("click", () => this.setLowered(!this.lowered));
        this.character.addEventListener("click", () => {
            if (this.lowered) this.setLowered(false);
        });

        this.updateToggle();

        // Active les transitions après le premier affichage (pas d'animation au chargement)
        requestAnimationFrame(() => requestAnimationFrame(() => {
            this.container.classList.add("ready");
        }));
    }

    loadLowered() {
        try {
            return localStorage.getItem(this.storageKey) === "1";
        } catch {
            return false;
        }
    }

    setLowered(lowered) {
        this.lowered = lowered;
        this.container.classList.toggle("lowered", lowered);
        this.updateToggle();

        try {
            localStorage.setItem(this.storageKey, lowered ? "1" : "0");
        } catch {
            // stockage indisponible : le choix ne sera simplement pas mémorisé
        }
    }

    updateToggle() {
        const label = this.lowered ? "Faire revenir Komi" : "Baisser Komi";
        this.toggleButton.textContent = this.lowered ? "▴" : "▾";
        this.toggleButton.setAttribute("aria-label", label);
        this.toggleButton.title = label;
        this.toggleButton.setAttribute("aria-expanded", String(!this.lowered));
    }

    showDialogue(id) {
        const dialogue = this.dialogues.dialogues[id];

        if (!dialogue) {
            console.warn("Dialogue introuvable :", id);
            return;
        }

        this.currentDialogue = id;

        this.window.classList.add("active");

        this.text.textContent = dialogue.text;

        this.setEmotion(dialogue.emotion || "idle");

        this.choices.innerHTML = "";

        dialogue.choices?.forEach(choice => {
            const button = document.createElement("button");

            button.textContent = choice.label;

            button.addEventListener("click", () => {
                this.handleChoice(choice);
            });

            this.choices.appendChild(button);
        });
    }

    setEmotion(emotion) {
        this.character.src =
            `mascotte/assets/sprites/${emotion}.png`;
    }

    handleChoice(choice) {
        switch (choice.action) {
            case "navigate":
                window.location.href = choice.url;
                break;

            default:
                if (choice.next) {
                    this.showDialogue(choice.next);
                }
        }
    }
}

document.addEventListener("DOMContentLoaded", () => {
    const element = document.querySelector("#mascotte");

    if (element) {
        window.mascotte = new Mascotte(element);
    }
});