[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / pageTableCell

# pageTableCell

Table cell

```tl
pageTableCell#34566b6a flags:# header:flags.0?true align_center:flags.3?true align_right:flags.4?true valign_middle:flags.5?true valign_bottom:flags.6?true text:flags.7?RichText colspan:flags.1?int rowspan:flags.2?int = PageTableCell;
```

* ID : `#34566b6a`
* Schema : API , Layer 233
* Added : [Layer 88](../../layer/88/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/pageTableCell/](https://tl.liveproto.dev/constructor/pageTableCell/)
* Telegram docs : [core.telegram.org/constructor/pageTableCell](https://core.telegram.org/constructor/pageTableCell)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `header` | `true` | Flag `flags.0` | Is this element part of the column header |
| `align_center` | `true` | Flag `flags.3` | Horizontally centered block |
| `align_right` | `true` | Flag `flags.4` | Right-aligned block |
| `valign_middle` | `true` | Flag `flags.5` | Vertically centered block |
| `valign_bottom` | `true` | Flag `flags.6` | Block vertically-aligned to the bottom |
| `text` | [`RichText`](../../type/RichText/README.md) | Optional `flags.7` | Content |
| `colspan` | `int` | Optional `flags.1` | For how many columns should this cell extend |
| `rowspan` | `int` | Optional `flags.2` | For how many rows should this cell extend |

## Type

[`PageTableCell`](../../type/PageTableCell/README.md)

## Related

[`pageBlockTable`](../../constructor/pageBlockTable/README.md) , [`pageTableRow`](../../constructor/pageTableRow/README.md) , [`page`](../../constructor/page/README.md) , [`pageButton`](../../constructor/pageButton/README.md) , [`pageCaption`](../../constructor/pageCaption/README.md) , [`webPage`](../../constructor/webPage/README.md) , [`pageBlockAnchor`](../../constructor/pageBlockAnchor/README.md) , [`pageBlockAudio`](../../constructor/pageBlockAudio/README.md)

## Layer history

* [Layer 88](../../layer/88/README.md) : Added
