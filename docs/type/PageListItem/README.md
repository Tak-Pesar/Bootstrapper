[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / PageListItem

# PageListItem

Item in block list

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/PageListItem/](https://tl.liveproto.dev/type/PageListItem/)
* Telegram docs : [core.telegram.org/type/PageListItem](https://core.telegram.org/type/PageListItem)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`pageListItemText`](../../constructor/pageListItemText/README.md) | `#2f58683c` | List item |
| [`pageListItemBlocks`](../../constructor/pageListItemBlocks/README.md) | `#63ca67aa` | List item |

## Signature

```tl
pageListItemText#2f58683c flags:# checkbox:flags.0?true checked:flags.1?true text:RichText = PageListItem;
pageListItemBlocks#63ca67aa flags:# checkbox:flags.0?true checked:flags.1?true blocks:Vector<PageBlock> = PageListItem;
```

## Used by

### Contained in 1

[`pageBlockList`](../../constructor/pageBlockList/README.md)

## Layer history

* [Layer 88](../../layer/88/README.md) : Added
