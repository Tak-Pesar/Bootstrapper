[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / PageListOrderedItem

# PageListOrderedItem

Represents an instant view ordered list

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/PageListOrderedItem/](https://tl.liveproto.dev/type/PageListOrderedItem/)
* Telegram docs : [core.telegram.org/type/PageListOrderedItem](https://core.telegram.org/type/PageListOrderedItem)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`pageListOrderedItemText`](../../constructor/pageListOrderedItemText/README.md) | `#15031189` | Ordered list of text items |
| [`pageListOrderedItemBlocks`](../../constructor/pageListOrderedItemBlocks/README.md) | `#8ff2d5f0` | Ordered list of IV blocks |

## Signature

```tl
pageListOrderedItemText#15031189 flags:# checkbox:flags.0?true checked:flags.1?true num:flags.2?string text:RichText value:flags.3?int type:flags.4?string = PageListOrderedItem;
pageListOrderedItemBlocks#8ff2d5f0 flags:# checkbox:flags.0?true checked:flags.1?true num:flags.2?string blocks:Vector<PageBlock> value:flags.3?int type:flags.4?string = PageListOrderedItem;
```

## Used by

### Contained in 1

[`pageBlockOrderedList`](../../constructor/pageBlockOrderedList/README.md)

## Layer history

* [Layer 88](../../layer/88/README.md) : Added
