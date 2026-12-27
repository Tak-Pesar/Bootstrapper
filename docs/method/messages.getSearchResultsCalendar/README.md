[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / getSearchResultsCalendar

# messages.getSearchResultsCalendar

Returns information about the next messages of the specified type in the chat split by days

```tl
messages.getSearchResultsCalendar#6aa3f6bd flags:# peer:InputPeer saved_peer_id:flags.2?InputPeer filter:MessagesFilter offset_id:int offset_date:int = messages.SearchResultsCalendar;
```

* ID : `#6aa3f6bd`
* Schema : API , Layer 233
* Added : [Layer 134](../../layer/134/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.getSearchResultsCalendar/](https://tl.liveproto.dev/method/messages.getSearchResultsCalendar/)
* Telegram docs : [core.telegram.org/method/messages.getSearchResultsCalendar](https://core.telegram.org/method/messages.getSearchResultsCalendar)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Peer where to search |
| `saved_peer_id` | [`InputPeer`](../../type/InputPeer/README.md) | Optional `flags.2` | Search within the saved message dialog with this ID |
| `filter` | [`MessagesFilter`](../../type/MessagesFilter/README.md) | Required | Message filter, [inputMessagesFilterEmpty](../../constructor/inputMessagesFilterEmpty/README.md), [inputMessagesFilterMyMentions](../../constructor/inputMessagesFilterMyMentions/README.md) filters are not supported by this method |
| `offset_id` | `int` | Required | Offsets for pagination, for more info click here |
| `offset_date` | `int` | Required | Offsets for pagination, for more info click here |

## Result

[`messages.SearchResultsCalendar`](../../type/messages.SearchResultsCalendar/README.md)

Constructors that can be returned : [`messages.searchResultsCalendar`](../../constructor/messages.searchResultsCalendar/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `FILTER_NOT_SUPPORTED` | The specified filter cannot be used in this context |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Related

[`messages.getSearchResultsPositions`](../../method/messages.getSearchResultsPositions/README.md) , [`messages.getPollResults`](../../method/messages.getPollResults/README.md) , [`messages.getInlineBotResults`](../../method/messages.getInlineBotResults/README.md) , [`messages.sendInlineBotResult`](../../method/messages.sendInlineBotResult/README.md) , [`messages.setBotPrecheckoutResults`](../../method/messages.setBotPrecheckoutResults/README.md) , [`messages.setBotShippingResults`](../../method/messages.setBotShippingResults/README.md) , [`messages.setInlineBotResults`](../../method/messages.setInlineBotResults/README.md) , [`messages.sendWebViewResultMessage`](../../method/messages.sendWebViewResultMessage/README.md)

## Layer history

* [Layer 170](../../layer/170/README.md) : Changed
* [Layer 134](../../layer/134/README.md) : Added
