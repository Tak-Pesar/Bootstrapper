[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / pageListItemBlocks

# pageListItemBlocks

List item

```tl
pageListItemBlocks#63ca67aa flags:# checkbox:flags.0?true checked:flags.1?true blocks:Vector<PageBlock> = PageListItem;
```

* ID : `#63ca67aa`
* Schema : API , Layer 233
* Added : [Layer 88](../../layer/88/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/pageListItemBlocks/](https://tl.liveproto.dev/constructor/pageListItemBlocks/)
* Telegram docs : [core.telegram.org/constructor/pageListItemBlocks](https://core.telegram.org/constructor/pageListItemBlocks)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field |  |
| `checkbox` | `true` | Flag `flags.0` |  |
| `checked` | `true` | Flag `flags.1` |  |
| `blocks` | `Vector<`[`PageBlock`](../../type/PageBlock/README.md)`>` | Required | Blocks |

## Type

[`PageListItem`](../../type/PageListItem/README.md)

Other constructors of this type : [`pageListItemText`](../../constructor/pageListItemText/README.md)

## Related

[`pageListOrderedItemBlocks`](../../constructor/pageListOrderedItemBlocks/README.md) , [`pageBlockList`](../../constructor/pageBlockList/README.md) , [`pageBlockOrderedList`](../../constructor/pageBlockOrderedList/README.md) , [`pageListItemText`](../../constructor/pageListItemText/README.md) , [`pageListOrderedItemText`](../../constructor/pageListOrderedItemText/README.md) , [`pageBlockAnchor`](../../constructor/pageBlockAnchor/README.md) , [`pageBlockAudio`](../../constructor/pageBlockAudio/README.md) , [`pageBlockBlockquote`](../../constructor/pageBlockBlockquote/README.md)

## Layer history

* [Layer 227](../../layer/227/README.md) : Changed
* [Layer 88](../../layer/88/README.md) : Added
