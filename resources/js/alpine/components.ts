import type Alpine from "alpinejs";

type ComponentModule = {
  default: (alpine: typeof Alpine) => void;
};

const components = new Map<string, () => Promise<ComponentModule>>([
  [
    "narsilCropper",
    function () {
      return import("@narsil-ui/alpine/input/input-asset");
    },
  ],
  [
    "narsilDropdownMenuSubmenu",
    function () {
      return import("@narsil-ui/alpine/dropdown-menu/dropdown-menu-submenu");
    },
  ],
  [
    "narsilFileInput",
    function () {
      return import("@narsil-ui/alpine/input/input-file");
    },
  ],
  [
    "narsilForm",
    function () {
      return import("@narsil-ui/alpine/form/form-root");
    },
  ],
  [
    "narsilFormField",
    function () {
      return import("@narsil-ui/alpine/form/form-field");
    },
  ],
  [
    "narsilRelationEditor",
    function () {
      return import("@narsil-ui/alpine/relation/relation-editor");
    },
  ],
  [
    "narsilResourceModal",
    function () {
      return import("@narsil-ui/alpine/resource-modal/resource-modal-root");
    },
  ],
  [
    "narsilRichTextEditor",
    function () {
      return import("@narsil-ui/alpine/rich-text-editor/rich-text-editor-root");
    },
  ],
  [
    "narsilSortableList",
    function () {
      return import("@narsil-ui/alpine/sortable/sortable-list");
    },
  ],
  [
    "narsilSortableRelations",
    function () {
      return import("@narsil-ui/alpine/sortable/sortable-relations");
    },
  ],
  [
    "narsilSortableTree",
    function () {
      return import("@narsil-ui/alpine/sortable/sortable-tree");
    },
  ],
  [
    "narsilTheme",
    function () {
      return import("@narsil-ui/alpine/theme/theme-root");
    },
  ],
]);

function registerAlpineComponents(alpine: typeof Alpine): void {
  const loaded = new Set<string>();
  const pending = new Map<string, Promise<void>>();

  alpine.interceptInit(
    alpine.skipDuringClone((element, skip): void => {
      const expression = element.getAttribute("x-data") ?? "";
      const name = expression.trim().match(/^([\w$]+)\s*\(/)?.[1] ?? "";
      const load = components.get(name);

      if (load && !loaded.has(name) && !element._x_ignore) {
        element._x_ignore = true;
        skip();

        let registration = pending.get(name);

        if (!registration) {
          registration = load().then((module): void => {
            module.default(alpine);
            loaded.add(name);
          });

          pending.set(name, registration);
        }

        registration
          .then((): void => {
            delete element._x_ignore;

            if (element.isConnected) {
              alpine.initTree(element);
            }
          })
          .catch((error: unknown): void => {
            pending.delete(name);
            console.error(`Unable to load Alpine component ${name}.`, error);
          });
      }
    }),
  );
}

export default registerAlpineComponents;
