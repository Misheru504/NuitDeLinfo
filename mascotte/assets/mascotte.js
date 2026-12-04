class Mascotte {
    constructor(element) {
        this.element = element;

        this.config = {
            dialogues: element.dataset.dialogue,
            outfit: element.dataset.outfit || "tenue-1",
            position: element.dataset.position || "right",
        };

        this.dialogues = {};
        this.currentDialogue = null;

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
            <div class="mascotte-container ${this.config.position}">

                <div class="mascotte-window">
                    <div class="mascotte-text"></div>

                    <div class="mascotte-choices"></div>
                </div>

                <img class="mascotte-character"
                     src="mascotte/assets/sprites/${this.config.outfit}/idle.png"
                     alt="Mascotte">

            </div>
        `;

        this.window = this.element.querySelector(".mascotte-window");
        this.character = this.element.querySelector(".mascotte-character");
        this.text = this.element.querySelector(".mascotte-text");
        this.choices = this.element.querySelector(".mascotte-choices");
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