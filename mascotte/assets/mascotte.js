class Mascotte {
    constructor(element)
    {
        this.element = element;

        this.config = {
            dialogues: element.dataset.dialogues,
            outfit: element.dataset.outfit,
            position: element.dataset.position,
        };

        this.dialogues = {};
        this.currentDialogue = null;
    }

    async init()
    {
        const response = await fetch(this.config.dialogues);
        if(!response.ok)
        {
            console.error("Impossible de charger les dialogues !");
            return;
        }

        this.dialogues = await response.json();

        this.render();

        this.showDialogue(this.dialogues.start);
    }

    render() {
        this.element.innerHTML = `
        <div class='mascotte-container ${this.config.position}'>
            <div class="mascotte-window">
                <button class="mascotte-close">x</button>
                <div class="mascotte-text"></div>
                <div class="mascotte-choices"></div>
            </div>
            <img class="mascotte-character"
                src="/mascotte/assets/sprites/${this.config.outfit}/idle.webp"
                alt="Mascotte">
        </div>`;

        this.window = this.element.querySelector(".mascotte-window");
        this.character = this.element.querySelector(".mascotte-character");
        this.text = this.element.querySelector(".mascotte-text");
        this.choices = this.element.querySelector(".mascotte-choices");

        this.element.querySelector(".mascotte-close").addEventListener("click", () => this.close());
    }
}