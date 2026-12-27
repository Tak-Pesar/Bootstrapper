[Overview](../../README.md) / [Constructors](../../constructors.md) / [messages](../../constructors.md#messages) / searchResultsPositions

# messages.searchResultsPositions

Information about sparse positions of messages

```tl
messages.searchResultsPositions#53b22baf count:int positions:Vector<SearchResultsPosition> = messages.SearchResultsPositions;
```

* ID : `#53b22baf`
* Schema : API , Layer 233
* Added : [Layer 134](../../layer/134/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/messages.searchResultsPositions/](https://tl.liveproto.dev/constructor/messages.searchResultsPositions/)
* Telegram docs : [core.telegram.org/constructor/messages.searchResultsPositions](https://core.telegram.org/constructor/messages.searchResultsPositions)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `count` | `int` | Required | Total number of found messages |
| `positions` | `Vector<`[`SearchResultsPosition`](../../type/SearchResultsPosition/README.md)`>` | Required | List of message positions |

## Type

[`messages.SearchResultsPositions`](../../type/messages.SearchResultsPositions/README.md)

## Related

[`messages.searchResultsCalendar`](../../constructor/messages.searchResultsCalendar/README.md) , [`messages.botResults`](../../constructor/messages.botResults/README.md) , [`messages.translateResult`](../../constructor/messages.translateResult/README.md) , [`messages.chatInviteJoinResultOk`](../../constructor/messages.chatInviteJoinResultOk/README.md) , [`messages.stickerSetInstallResultArchive`](../../constructor/messages.stickerSetInstallResultArchive/README.md) , [`messages.stickerSetInstallResultSuccess`](../../constructor/messages.stickerSetInstallResultSuccess/README.md) , [`messages.chatInviteJoinResultWebView`](../../constructor/messages.chatInviteJoinResultWebView/README.md)

## Layer history

* [Layer 134](../../layer/134/README.md) : Added
