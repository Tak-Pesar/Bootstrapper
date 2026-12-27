[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / getSearchCounters

# messages.getSearchCounters

Get the number of results that would be found by a [messages.search](../../method/messages.search/README.md) call with the same parameters

```tl
messages.getSearchCounters#1bbcf300 flags:# peer:InputPeer saved_peer_id:flags.2?InputPeer top_msg_id:flags.0?int filters:Vector<MessagesFilter> = Vector<messages.SearchCounter>;
```

* ID : `#1bbcf300`
* Schema : API , Layer 233
* Added : [Layer 100](../../layer/100/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.getSearchCounters/](https://tl.liveproto.dev/method/messages.getSearchCounters/)
* Telegram docs : [core.telegram.org/method/messages.getSearchCounters](https://core.telegram.org/method/messages.getSearchCounters)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Peer where to search |
| `saved_peer_id` | [`InputPeer`](../../type/InputPeer/README.md) | Optional `flags.2` | Search within the saved message dialog with this ID |
| `top_msg_id` | `int` | Optional `flags.0` | If set, consider only messages within the specified forum topic |
| `filters` | `Vector<`[`MessagesFilter`](../../type/MessagesFilter/README.md)`>` | Required | Search filters |

## Result

`Vector<`[`messages.SearchCounter`](../../type/messages.SearchCounter/README.md)`>`

Constructors that can be returned : [`messages.searchCounter`](../../constructor/messages.searchCounter/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Layer history

* [Layer 170](../../layer/170/README.md) : Changed
* [Layer 148](../../layer/148/README.md) : Changed
* [Layer 100](../../layer/100/README.md) : Added
