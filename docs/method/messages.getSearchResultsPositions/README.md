[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / getSearchResultsPositions

# messages.getSearchResultsPositions

Returns sparse positions of messages of the specified type in the chat to be used for shared media scroll implementation

```tl
messages.getSearchResultsPositions#9c7f2f10 flags:# peer:InputPeer saved_peer_id:flags.2?InputPeer filter:MessagesFilter offset_id:int limit:int = messages.SearchResultsPositions;
```

* ID : `#9c7f2f10`
* Schema : API , Layer 233
* Added : [Layer 134](../../layer/134/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.getSearchResultsPositions/](https://tl.liveproto.dev/method/messages.getSearchResultsPositions/)
* Telegram docs : [core.telegram.org/method/messages.getSearchResultsPositions](https://core.telegram.org/method/messages.getSearchResultsPositions)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Peer where to search |
| `saved_peer_id` | [`InputPeer`](../../type/InputPeer/README.md) | Optional `flags.2` | Search within the saved message dialog with this ID |
| `filter` | [`MessagesFilter`](../../type/MessagesFilter/README.md) | Required | Message filter, [inputMessagesFilterEmpty](../../constructor/inputMessagesFilterEmpty/README.md), [inputMessagesFilterMyMentions](../../constructor/inputMessagesFilterMyMentions/README.md) filters are not supported by this method |
| `offset_id` | `int` | Required | Offsets for pagination, for more info click here |
| `limit` | `int` | Required | Maximum number of results to return, see pagination |

## Result

[`messages.SearchResultsPositions`](../../type/messages.SearchResultsPositions/README.md)

Constructors that can be returned : [`messages.searchResultsPositions`](../../constructor/messages.searchResultsPositions/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Related

[`messages.getSearchResultsCalendar`](../../method/messages.getSearchResultsCalendar/README.md) , [`messages.getPollResults`](../../method/messages.getPollResults/README.md) , [`messages.getInlineBotResults`](../../method/messages.getInlineBotResults/README.md) , [`messages.sendInlineBotResult`](../../method/messages.sendInlineBotResult/README.md) , [`messages.setBotPrecheckoutResults`](../../method/messages.setBotPrecheckoutResults/README.md) , [`messages.setBotShippingResults`](../../method/messages.setBotShippingResults/README.md) , [`messages.setInlineBotResults`](../../method/messages.setInlineBotResults/README.md) , [`messages.sendWebViewResultMessage`](../../method/messages.sendWebViewResultMessage/README.md)

## Layer history

* [Layer 170](../../layer/170/README.md) : Changed
* [Layer 134](../../layer/134/README.md) : Added
