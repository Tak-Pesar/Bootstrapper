[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / Page

# Page

Instant view page

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/Page/](https://tl.liveproto.dev/type/Page/)
* Telegram docs : [core.telegram.org/type/Page](https://core.telegram.org/type/Page)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`page`](../../constructor/page/README.md) | `#98657f0d` | Instant view page |

## Signature

```tl
page#98657f0d flags:# part:flags.0?true rtl:flags.1?true v2:flags.2?true url:string blocks:Vector<PageBlock> photos:Vector<Photo> documents:Vector<Document> views:flags.3?int = Page;
```

## Used by

### Contained in 1

[`webPage`](../../constructor/webPage/README.md)

## Layer history

* [Layer 59](../../layer/59/README.md) : Added
