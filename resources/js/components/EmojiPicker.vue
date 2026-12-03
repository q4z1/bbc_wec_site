<template>
    <el-popover v-model:visible="open" placement="top-end" :width="352" trigger="click" popper-class="emoji-picker-popper">
        <template #reference>
            <el-button class="emoji-picker-toggle" title="Insert emoji">😀</el-button>
        </template>
        <div class="emoji-picker">
            <div class="ep-tabs">
                <button v-for="(cat, i) in categories" :key="cat.label" type="button" class="ep-tab"
                    :class="{ active: i === activeCat }" :title="cat.label" @click="jumpTo(i)">{{ cat.icon }}</button>
            </div>
            <div class="ep-scroll" ref="scroll" @scroll="onScroll">
                <div v-for="(cat, i) in categories" :key="cat.label" class="ep-section" :ref="el => sections[i] = el">
                    <div class="ep-section-title">{{ cat.label }}</div>
                    <div class="ep-grid">
                        <button v-for="e in cat.emojis" :key="e" type="button" class="ep-emoji" @click="pick(e)">{{ e }}</button>
                    </div>
                </div>
            </div>
        </div>
    </el-popover>
</template>
<script>
import categories from '../pokerthEmojis.js';

export default {
    emits: ['pick'],
    data() {
        return { open: false, activeCat: 0, categories, sections: [] };
    },
    methods: {
        pick(emoji) {
            this.$emit('pick', emoji);
            this.open = false;
        },
        jumpTo(i) {
            const box = this.$refs.scroll;
            const sec = this.sections[i];
            if (box && sec) box.scrollTop = sec.offsetTop; // .ep-scroll is the offsetParent (position: relative)
            this.activeCat = i;
        },
        onScroll() {
            const box = this.$refs.scroll;
            if (!box) return;
            const top = box.scrollTop + 4;
            let active = 0;
            this.sections.forEach((sec, i) => { if (sec && sec.offsetTop <= top) active = i; });
            this.activeCat = active;
        },
    },
};
</script>
<style lang="scss">
.emoji-picker-popper.el-popover {
    padding: 6px;
}
.emoji-picker-toggle.el-button {
    font-size: 1.15em;
    padding: 8px 10px;
}
.emoji-picker {
    font-family: "Apple Color Emoji", "Segoe UI Emoji", "Noto Color Emoji", sans-serif;
    .ep-tabs {
        display: flex;
        flex-wrap: wrap;
        gap: 2px;
        padding-bottom: 4px;
        border-bottom: 1px solid var(--el-border-color);
    }
    .ep-tab {
        border: none;
        background: transparent;
        font-size: 18px;
        line-height: 1;
        padding: 4px;
        border-radius: 4px;
        cursor: pointer;
        opacity: 0.6;
        &:hover { opacity: 1; background: var(--el-fill-color-light); }
        &.active { opacity: 1; background: var(--el-fill-color); }
    }
    .ep-scroll {
        position: relative;
        height: 260px;
        overflow-y: auto;
        margin-top: 4px;
    }
    .ep-section-title {
        font-family: var(--el-font-family);
        font-size: 12px;
        font-weight: 600;
        color: var(--el-text-color-secondary);
        padding: 4px 2px 2px;
    }
    .ep-grid {
        display: grid;
        grid-template-columns: repeat(9, 1fr);
    }
    .ep-emoji {
        border: none;
        background: transparent;
        font-size: 22px;
        line-height: 1;
        padding: 4px 0;
        border-radius: 6px;
        cursor: pointer;
        &:hover { background: var(--el-fill-color); }
    }
}
</style>
