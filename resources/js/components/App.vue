<template>
    <div v-if="article !== null" class="alert alert-primary" role="alert">
        Добавлена новая статья:
        <strong>
            <a :href="`/articles/${article.id}`">
                {{ article.title }}
            </a>
        </strong>
    </div>
</template>

<script>
export default {
    data() {
        return {
            article: null,
        };
    },

    created() {
        window.Echo.channel('test')
            .listen('NewArticleEvent', (data) => {
                console.log(data);
                this.article = data.article;
            });
    },
};
</script>
