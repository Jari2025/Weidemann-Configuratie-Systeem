import configuratieData from './configuratie-data.json';

const defaultMachine = configuratieData.machineOptions.find(
    option => option.value === configuratieData.defaultMachine,
);

if (!defaultMachine) {
    throw new Error(`Unknown default machine: ${configuratieData.defaultMachine}`);
}

const extraOptionCategories = [
    'Basis / algemene uitrusting',
    'Bestuurdersplaats / cabine',
    'Verlichting',
    'Toelating voor het wegverkeer',
    'Aandrijving / assen',
    'Banden',
    'Laadinrichting / snelwisselsysteem',
    'Hydrauliek',
    'Hydrauliek vooraan',
    'Hydrauliek achteraan',
    'Elektriciteit',
    'Veiligheidsopties',
    'Lakwerk',
    'Overige zaken',
    'Trekhaken / aanhangwagenkoppelingen',
];

function createMachine(id) {
    return {
        id,
        model: defaultMachine.value,
        type: defaultMachine.type,
        name: defaultMachine.name,
        image: defaultMachine.image,
        expanded: true,
        removing: false,
        selected: {},
        cabFrameColor: '#2D3131',
        bodyColor: '#CD2632',
        note: '',
        extraOptions: Array(extraOptionCategories.length).fill(''),
    };
}

export default function registerMachineConfigurator(Alpine) {
    Alpine.data('machineConfigurator', () => ({
        nextMachineId: 2,
        machines: [createMachine(1)],
        machineOptions: configuratieData.machineOptions,
        extraOptionCategories,
        categories: configuratieData.categories,
        activeMachineId: null,
        activeCategory: null,
        categoryTriggerId: null,
        editing: [],
        pendingMachineId: null,
        deleteTriggerId: null,
        deleteConfirmationOpen: false,

        updateMachine(machine) {
            const option = this.machineOptions.find(
                item => item.value === machine.model,
            );

            if (option) {
                machine.type = option.type;
                machine.name = option.name;
                machine.image = option.image;
            }
        },

        machineOptionsForType(type) {
            return this.machineOptions.filter(
                option => option.type === type,
            );
        },

        trapDialogFocus(event, dialogId) {
            const dialog = document.getElementById(dialogId);
            const focusableElements = dialog
                ? [...dialog.querySelectorAll(
                    'button:not([disabled]), input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])',
                )].filter(element => element.offsetParent !== null)
                : [];

            if (focusableElements.length === 0) {
                return;
            }

            const firstElement = focusableElements[0];
            const lastElement = focusableElements[focusableElements.length - 1];

            if (event.shiftKey && document.activeElement === firstElement) {
                event.preventDefault();
                lastElement.focus();
            } else if (!event.shiftKey && document.activeElement === lastElement) {
                event.preventDefault();
                firstElement.focus();
            }
        },

        addMachine() {
            this.machines.push(createMachine(this.nextMachineId++));
        },

        saveConfiguration(machine) {
            if (window.scrollY <= 0) {
                machine.expanded = false;
                return;
            }

            document.addEventListener('scrollend', () => {
                machine.expanded = false;
            }, { once: true });
            window.scrollTo({ top: 0, behavior: 'smooth' });
        },

        removeMachine(id) {
            const machine = this.machines.find(item => item.id === id);

            if (this.machines.length > 1 && machine && !machine.removing) {
                machine.removing = true;

                const removalDelay = window.matchMedia('(prefers-reduced-motion: reduce)').matches
                    ? 0
                    : 220;

                window.setTimeout(() => {
                    this.machines = this.machines.filter(
                        item => item.id !== id,
                    );
                }, removalDelay);
            }
        },

        requestMachineRemoval(id, trigger) {
            this.pendingMachineId = id;
            this.deleteTriggerId = trigger.currentTarget.id;
            this.deleteConfirmationOpen = true;
            this.$nextTick(() => {
                document.getElementById('cancel-machine-removal')?.focus();
            });
        },

        pendingMachineName() {
            return this.machines.find(
                machine => machine.id === this.pendingMachineId,
            )?.name ?? 'Machine';
        },

        confirmMachineRemoval() {
            if (this.pendingMachineId === null) {
                return;
            }

            const machineIndex = this.machines.findIndex(
                machine => machine.id === this.pendingMachineId,
            );
            const nextMachineId = this.machines[machineIndex + 1]?.id
                ?? this.machines[machineIndex - 1]?.id;
            const machineId = this.pendingMachineId;

            this.removeMachine(machineId);
            this.closeMachineDeleteConfirmation(false);

            this.$nextTick(() => {
                const nextMachineButton = nextMachineId
                    ? document.querySelector(`[data-machine-toggle="${nextMachineId}"]`)
                    : null;

                (nextMachineButton ?? document.getElementById('add-machine'))?.focus({
                    preventScroll: true,
                });
            });
        },

        closeMachineDeleteConfirmation(restoreFocus = true) {
            const triggerId = this.deleteTriggerId;

            this.deleteConfirmationOpen = false;
            this.pendingMachineId = null;
            this.deleteTriggerId = null;

            if (restoreFocus && triggerId) {
                this.$nextTick(() => document.getElementById(triggerId)?.focus({
                    preventScroll: true,
                }));
            }
        },

        selectedOptions(machine) {
            return machine.extraOptions.filter(option => option !== '');
        },

        selectedAttachments(machine) {
            return this.categories.filter(
                category => (machine.selected[category.id] || []).length > 0,
            );
        },

        openCategory(machine, category, trigger) {
            this.activeMachineId = machine.id;
            this.activeCategory = category;
            this.editing = [
                ...(machine.selected[category.id] || []),
            ];
            this.categoryTriggerId = trigger.currentTarget.id;
            this.$nextTick(() => {
                document.getElementById('category-dialog-close')?.focus();
            });
        },

        saveCategory() {
            const machine = this.machines.find(
                item => item.id === this.activeMachineId,
            );

            if (machine && this.activeCategory) {
                machine.selected[this.activeCategory.id] = [
                    ...this.editing,
                ];
            }

            this.closeCategory();
        },

        closeCategory() {
            const triggerId = this.categoryTriggerId;

            this.activeMachineId = null;
            this.activeCategory = null;
            this.editing = [];
            this.categoryTriggerId = null;

            this.$nextTick(() => document.getElementById(triggerId)?.focus({
                preventScroll: true,
            }));
        },
    }));
}
