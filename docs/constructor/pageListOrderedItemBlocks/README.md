[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / pageListOrderedItemBlocks

# pageListOrderedItemBlocks

Ordered list of IV blocks

```tl
pageListOrderedItemBlocks#8ff2d5f0 flags:# checkbox:flags.0?true checked:flags.1?true num:flags.2?string blocks:Vector<PageBlock> value:flags.3?int type:flags.4?string = PageListOrderedItem;
```

* ID : `#8ff2d5f0`
* Schema : API , Layer 233
* Added : [Layer 88](../../layer/88/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/pageListOrderedItemBlocks/](https://tl.liveproto.dev/constructor/pageListOrderedItemBlocks/)
* Telegram docs : [core.telegram.org/constructor/pageListOrderedItemBlocks](https://core.telegram.org/constructor/pageListOrderedItemBlocks)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field |  |
| `checkbox` | `true` | Flag `flags.0` |  |
| `checked` | `true` | Flag `flags.1` |  |
| `num` | `string` | Optional `flags.2` | Number of element within ordered list |
| `blocks` | `Vector<`[`PageBlock`](../../type/PageBlock/README.md)`>` | Required | Item contents |
| `value` | `int` | Optional `flags.3` |  |
| `type` | `string` | Optional `flags.4` |  |

## Type

[`PageListOrderedItem`](../../type/PageListOrderedItem/README.md)

Other constructors of this type : [`pageListOrderedItemText`](../../constructor/pageListOrderedItemText/README.md)

## Related

[`pageBlockOrderedList`](../../constructor/pageBlockOrderedList/README.md) , [`pageListItemBlocks`](../../constructor/pageListItemBlocks/README.md) , [`pageListOrderedItemText`](../../constructor/pageListOrderedItemText/README.md) , [`pageBlockList`](../../constructor/pageBlockList/README.md) , [`pageListItemText`](../../constructor/pageListItemText/README.md) , [`pageBlockAnchor`](../../constructor/pageBlockAnchor/README.md) , [`pageBlockAudio`](../../constructor/pageBlockAudio/README.md) , [`pageBlockBlockquote`](../../constructor/pageBlockBlockquote/README.md)

## Layer history

* [Layer 227](../../layer/227/README.md) : Changed
* [Layer 88](../../layer/88/README.md) : Added
