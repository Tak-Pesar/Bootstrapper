[Overview](../../README.md) / [Methods](../../methods.md) / [bots](../../methods.md#bots) / checkDownloadFileParams

# bots.checkDownloadFileParams

Check if a mini app can request the download of a specific file: called when handling web\_app\_request\_file\_download events

```tl
bots.checkDownloadFileParams#50077589 bot:InputUser file_name:string url:string = Bool;
```

* ID : `#50077589`
* Schema : API , Layer 233
* Added : [Layer 193](../../layer/193/README.md)
* LiveProto TL : [tl.liveproto.dev/method/bots.checkDownloadFileParams/](https://tl.liveproto.dev/method/bots.checkDownloadFileParams/)
* Telegram docs : [core.telegram.org/method/bots.checkDownloadFileParams](https://core.telegram.org/method/bots.checkDownloadFileParams)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `bot` | [`InputUser`](../../type/InputUser/README.md) | Required | The bot that owns the mini app that requested the download |
| `file_name` | `string` | Required | The filename from the web\_app\_request\_file\_download event |
| `url` | `string` | Required | The url from the web\_app\_request\_file\_download event |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `BOT_INVALID` | This is not a valid bot |

## Layer history

* [Layer 193](../../layer/193/README.md) : Added
