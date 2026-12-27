[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / webPage

# webPage

Webpage preview

```tl
webPage#e89c45b2 flags:# has_large_media:flags.13?true video_cover_photo:flags.14?true id:long url:string display_url:string hash:int type:flags.0?string site_name:flags.1?string title:flags.2?string description:flags.3?string photo:flags.4?Photo embed_url:flags.5?string embed_type:flags.5?string embed_width:flags.6?int embed_height:flags.6?int duration:flags.7?int author:flags.8?string document:flags.9?Document cached_page:flags.10?Page attributes:flags.12?Vector<WebPageAttribute> = WebPage;
```

* ID : `#e89c45b2`
* Schema : API , Layer 233
* Added : [Layer 26](../../layer/26/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/webPage/](https://tl.liveproto.dev/constructor/webPage/)
* Telegram docs : [core.telegram.org/constructor/webPage](https://core.telegram.org/constructor/webPage)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `has_large_media` | `true` | Flag `flags.13` | Whether the size of the media in the preview can be changed |
| `video_cover_photo` | `true` | Flag `flags.14` | Represents a custom video cover |
| `id` | `long` | Required | Preview ID |
| `url` | `string` | Required | URL of previewed webpage |
| `display_url` | `string` | Required | Webpage URL to be displayed to the user |
| `hash` | `int` | Required | Hash used for caching, for more info click here |
| `type` | `string` | Optional `flags.0` | Type of the web page, which influences how the preview is rendered (i.e. which extra action button is offered, where the media is taken from, and which [WebPageAttribute](../../type/WebPageAttribute/README.md) is present in the attributes field). See above for the list of possible values |
| `site_name` | `string` | Optional `flags.1` | Short name of the site (e.g., Google Docs, App Store) |
| `title` | `string` | Optional `flags.2` | Title of the content |
| `description` | `string` | Optional `flags.3` | Content description |
| `photo` | [`Photo`](../../type/Photo/README.md) | Optional `flags.4` | Image representing the content |
| `embed_url` | `string` | Optional `flags.5` | URL to show in the embedded preview |
| `embed_type` | `string` | Optional `flags.5` | MIME type of the embedded preview, (e.g., text/html or video/mp4) |
| `embed_width` | `int` | Optional `flags.6` | Width of the embedded preview |
| `embed_height` | `int` | Optional `flags.6` | Height of the embedded preview |
| `duration` | `int` | Optional `flags.7` | Duration of the content, in seconds |
| `author` | `string` | Optional `flags.8` | Author of the content |
| `document` | [`Document`](../../type/Document/README.md) | Optional `flags.9` | Preview of the content as a media file |
| `cached_page` | [`Page`](../../type/Page/README.md) | Optional `flags.10` | Page contents in instant view format |
| `attributes` | `Vector<`[`WebPageAttribute`](../../type/WebPageAttribute/README.md)`>` | Optional `flags.12` | Webpage attributes |

## Type

[`WebPage`](../../type/WebPage/README.md)

Other constructors of this type : [`webPageEmpty`](../../constructor/webPageEmpty/README.md) , [`webPagePending`](../../constructor/webPagePending/README.md) , [`webPageNotModified`](../../constructor/webPageNotModified/README.md)

## Related

[`updateWebPage`](../../constructor/updateWebPage/README.md) , [`webPageEmpty`](../../constructor/webPageEmpty/README.md) , [`webPagePending`](../../constructor/webPagePending/README.md) , [`inputMediaWebPage`](../../constructor/inputMediaWebPage/README.md) , [`messageMediaWebPage`](../../constructor/messageMediaWebPage/README.md) , [`updateChannelWebPage`](../../constructor/updateChannelWebPage/README.md) , [`webPageAttributeStory`](../../constructor/webPageAttributeStory/README.md) , [`webPageAttributeTheme`](../../constructor/webPageAttributeTheme/README.md)

## Layer history

* [Layer 198](../../layer/198/README.md) : Changed
* [Layer 166](../../layer/166/README.md) : Changed
* [Layer 108](../../layer/108/README.md) : Changed
* [Layer 105](../../layer/105/README.md) : Changed
* [Layer 59](../../layer/59/README.md) : Changed
* [Layer 35](../../layer/35/README.md) : Changed
* [Layer 26](../../layer/26/README.md) : Added
