[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / pageListOrderedItemText

# pageListOrderedItemText

Ordered list of text items

```tl
pageListOrderedItemText#15031189 flags:# checkbox:flags.0?true checked:flags.1?true num:flags.2?string text:RichText value:flags.3?int type:flags.4?string = PageListOrderedItem;
```

* ID : `#15031189`
* Schema : API , Layer 233
* Added : [Layer 88](../../layer/88/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/pageListOrderedItemText/](https://tl.liveproto.dev/constructor/pageListOrderedItemText/)
* Telegram docs : [core.telegram.org/constructor/pageListOrderedItemText](https://core.telegram.org/constructor/pageListOrderedItemText)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field |  |
| `checkbox` | `true` | Flag `flags.0` |  |
| `checked` | `true` | Flag `flags.1` |  |
| `num` | `string` | Optional `flags.2` | Number of element within ordered list |
| `text` | [`RichText`](../../type/RichText/README.md) | Required | Text |
| `value` | `int` | Optional `flags.3` |  |
| `type` | `string` | Optional `flags.4` |  |

## Type

[`PageListOrderedItem`](../../type/PageListOrderedItem/README.md)

Other constructors of this type : [`pageListOrderedItemBlocks`](../../constructor/pageListOrderedItemBlocks/README.md)

## Related

[`pageListItemText`](../../constructor/pageListItemText/README.md) , [`pageListOrderedItemBlocks`](../../constructor/pageListOrderedItemBlocks/README.md) , [`pageBlockOrderedList`](../../constructor/pageBlockOrderedList/README.md) , [`pageListItemBlocks`](../../constructor/pageListItemBlocks/README.md) , [`pageBlockList`](../../constructor/pageBlockList/README.md) , [`page`](../../constructor/page/README.md) , [`emojiList`](../../constructor/emojiList/README.md) , [`pageButton`](../../constructor/pageButton/README.md)

## Layer history

* [Layer 227](../../layer/227/README.md) : Changed
* [Layer 88](../../layer/88/README.md) : Added
