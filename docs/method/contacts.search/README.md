[Overview](../../README.md) / [Methods](../../methods.md) / [contacts](../../methods.md#contacts) / search

# contacts.search

Returns users found by username substring

```tl
contacts.search#5f58d0f flags:# broadcasts:flags.0?true bots:flags.1?true q:string limit:int = contacts.Found;
```

* ID : `#05f58d0f`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/method/contacts.search/](https://tl.liveproto.dev/method/contacts.search/)
* Telegram docs : [core.telegram.org/method/contacts.search](https://core.telegram.org/method/contacts.search)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field |  |
| `broadcasts` | `true` | Flag `flags.0` |  |
| `bots` | `true` | Flag `flags.1` |  |
| `q` | `string` | Required | Target substring |
| `limit` | `int` | Required | Maximum number of users to be returned |

## Result

[`contacts.Found`](../../type/contacts.Found/README.md)

Constructors that can be returned : [`contacts.found`](../../constructor/contacts.found/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `QUERY_TOO_SHORT` | The query string is too short |
| 400 | `SEARCH_QUERY_EMPTY` | The search query is empty |

## Layer history

* [Layer 227](../../layer/227/README.md) : Changed
* [Layer 14](../../layer/14/README.md) : Added
