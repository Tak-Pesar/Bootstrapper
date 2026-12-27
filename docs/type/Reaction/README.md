[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / Reaction

# Reaction

Message reaction

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/Reaction/](https://tl.liveproto.dev/type/Reaction/)
* Telegram docs : [core.telegram.org/type/Reaction](https://core.telegram.org/type/Reaction)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`reactionEmpty`](../../constructor/reactionEmpty/README.md) | `#79f5d419` | No reaction |
| [`reactionEmoji`](../../constructor/reactionEmoji/README.md) | `#1b2286b8` | Normal emoji message reaction |
| [`reactionCustomEmoji`](../../constructor/reactionCustomEmoji/README.md) | `#8935fc73` | Custom emoji message reaction |
| [`reactionPaid`](../../constructor/reactionPaid/README.md) | `#523da4eb` | Represents a paid Telegram Star reaction |

## Signature

```tl
reactionEmpty#79f5d419 = Reaction;
reactionEmoji#1b2286b8 emoticon:string = Reaction;
reactionCustomEmoji#8935fc73 document_id:long = Reaction;
reactionPaid#523da4eb = Reaction;
```

## Used by

### Accepted by 7

[`messages.getMessageReactionsList`](../../method/messages.getMessageReactionsList/README.md) , [`messages.search`](../../method/messages.search/README.md) , [`messages.sendReaction`](../../method/messages.sendReaction/README.md) , [`messages.setDefaultReaction`](../../method/messages.setDefaultReaction/README.md) , [`messages.updateSavedReactionTag`](../../method/messages.updateSavedReactionTag/README.md) , [`stories.getStoryReactionsList`](../../method/stories.getStoryReactionsList/README.md) , [`stories.sendReaction`](../../method/stories.sendReaction/README.md)

### Contained in 14

[`chatReactionsSome`](../../constructor/chatReactionsSome/README.md) , [`config`](../../constructor/config/README.md) , [`mediaAreaSuggestedReaction`](../../constructor/mediaAreaSuggestedReaction/README.md) , [`messagePeerReaction`](../../constructor/messagePeerReaction/README.md) , [`messages.reactions`](../../constructor/messages.reactions/README.md) , [`reactionCount`](../../constructor/reactionCount/README.md) , [`savedReactionTag`](../../constructor/savedReactionTag/README.md) , [`shareThemeEmojiBackdrop`](../../constructor/shareThemeEmojiBackdrop/README.md) , [`storyItem`](../../constructor/storyItem/README.md) , [`storyReaction`](../../constructor/storyReaction/README.md) , [`storyView`](../../constructor/storyView/README.md) , [`updateBotMessageReaction`](../../constructor/updateBotMessageReaction/README.md) , [`updateNewStoryReaction`](../../constructor/updateNewStoryReaction/README.md) , [`updateSentStoryReaction`](../../constructor/updateSentStoryReaction/README.md)

## Layer history

* [Layer 145](../../layer/145/README.md) : Added
