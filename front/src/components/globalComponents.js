import { defineAsyncComponent } from "vue";

export default (app) => {
    // Elements
    app.component(
        "Modal",
        defineAsyncComponent(() => import("@/components/elements/Modal.vue"))
    );
    app.component(
        "Button",
        defineAsyncComponent(() => import("@/components/elements/Button.vue"))
    );
    app.component(
        "Table",
        defineAsyncComponent(() => import("@/components/elements/Table.vue"))
    );
    app.component(
        "Pagination",
        defineAsyncComponent(() => import("@/components/elements/Pagination.vue"))
    );
    app.component(
        "Loading",
        defineAsyncComponent(() => import("@/components/elements/Loading.vue"))
    );
    app.component(
        "FormGenerator",
        defineAsyncComponent(() => import("@/components/elements/FormGenerator.vue"))
    );
    app.component(
        "FiltersGenerator",
        defineAsyncComponent(() => import("@/components/elements/FiltersGenerator.vue"))
    );

    // Layout
    app.component(
        "PageHeader",
        defineAsyncComponent(() => import("@/components/layout/PageHeader.vue"))
    );
    app.component(
        "ListCard",
        defineAsyncComponent(() => import("@/components/layout/ListCard.vue"))
    );

    // States
    app.component(
        "ErrorState",
        defineAsyncComponent(() => import("@/components/layout/states/ErrorState.vue"))
    );
    app.component(
        "EmptyState",
        defineAsyncComponent(() => import("@/components/layout/states/EmptyState.vue"))
    );
    app.component(
        "LoadingCard",
        defineAsyncComponent(() => import("@/components/layout/states/LoadingCard.vue"))
    );
};
