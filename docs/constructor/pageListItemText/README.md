[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / pageListItemText

# pageListItemText

List item

```tl
pageListItemText#2f58683c flags:# checkbox:flags.0?true checked:flags.1?true text:RichText = PageListItem;
```

* ID : `#2f58683c`
* Schema : API , Layer 233
* Added : [Layer 88](../../layer/88/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/pageListItemText/](https://tl.liveproto.dev/constructor/pageListItemText/)
* Telegram docs : [core.telegram.org/constructor/pageListItemText](https://core.telegram.org/constructor/pageListItemText)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field |  |
| `checkbox` | `true` | Flag `flags.0` |  |
| `checked` | `true` | Flag `flags.1` |  |
| `text` | [`RichText`](../../type/RichText/README.md) | Required | Text |

## Type

[`PageListItem`](../../type/PageListItem/README.md)

Other constructors of this type : [`pageListItemBlocks`](../../constructor/pageListItemBlocks/README.md)

## Related

[`pageListOrderedItemText`](../../constructor/pageListOrderedItemText/README.md) , [`pageListItemBlocks`](../../constructor/pageListItemBlocks/README.md) , [`pageListOrderedItemBlocks`](../../constructor/pageListOrderedItemBlocks/README.md) , [`pageBlockList`](../../constructor/pageBlockList/README.md) , [`pageBlockOrderedList`](../../constructor/pageBlockOrderedList/README.md) , [`page`](../../constructor/page/README.md) , [`emojiList`](../../constructor/emojiList/README.md) , [`pageButton`](../../constructor/pageButton/README.md)

## Layer history

* [Layer 227](../../layer/227/README.md) : Changed
* [Layer 88](../../layer/88/README.md) : Added
