[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / pageRelatedArticle

# pageRelatedArticle

Related article

```tl
pageRelatedArticle#b390dc08 flags:# url:string webpage_id:long title:flags.0?string description:flags.1?string photo_id:flags.2?long author:flags.3?string published_date:flags.4?int = PageRelatedArticle;
```

* ID : `#b390dc08`
* Schema : API , Layer 233
* Added : [Layer 88](../../layer/88/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/pageRelatedArticle/](https://tl.liveproto.dev/constructor/pageRelatedArticle/)
* Telegram docs : [core.telegram.org/constructor/pageRelatedArticle](https://core.telegram.org/constructor/pageRelatedArticle)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `url` | `string` | Required | URL of article |
| `webpage_id` | `long` | Required | Webpage ID of generated IV preview |
| `title` | `string` | Optional `flags.0` | Title |
| `description` | `string` | Optional `flags.1` | Description |
| `photo_id` | `long` | Optional `flags.2` | ID of preview photo |
| `author` | `string` | Optional `flags.3` | Author name |
| `published_date` | `int` | Optional `flags.4` | Date of publication |

## Type

[`PageRelatedArticle`](../../type/PageRelatedArticle/README.md)

## Related

[`pageBlockRelatedArticles`](../../constructor/pageBlockRelatedArticles/README.md) , [`page`](../../constructor/page/README.md) , [`pageButton`](../../constructor/pageButton/README.md) , [`pageCaption`](../../constructor/pageCaption/README.md) , [`webPage`](../../constructor/webPage/README.md) , [`pageBlockAnchor`](../../constructor/pageBlockAnchor/README.md) , [`pageBlockAudio`](../../constructor/pageBlockAudio/README.md) , [`pageBlockBlockquote`](../../constructor/pageBlockBlockquote/README.md)

## Layer history

* [Layer 89](../../layer/89/README.md) : Changed
* [Layer 88](../../layer/88/README.md) : Added
