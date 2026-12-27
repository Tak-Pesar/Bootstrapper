[Overview](../../README.md) / [Methods](../../methods.md) / [contacts](../../methods.md#contacts) / getSponsoredPeers

# contacts.getSponsoredPeers

Obtain a list of sponsored peer search results for a given query

```tl
contacts.getSponsoredPeers#b6c8c393 q:string = contacts.SponsoredPeers;
```

* ID : `#b6c8c393`
* Schema : API , Layer 233
* Added : [Layer 201](../../layer/201/README.md)
* LiveProto TL : [tl.liveproto.dev/method/contacts.getSponsoredPeers/](https://tl.liveproto.dev/method/contacts.getSponsoredPeers/)
* Telegram docs : [core.telegram.org/method/contacts.getSponsoredPeers](https://core.telegram.org/method/contacts.getSponsoredPeers)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `q` | `string` | Required | The query |

## Result

[`contacts.SponsoredPeers`](../../type/contacts.SponsoredPeers/README.md)

Constructors that can be returned : [`contacts.sponsoredPeersEmpty`](../../constructor/contacts.sponsoredPeersEmpty/README.md) , [`contacts.sponsoredPeers`](../../constructor/contacts.sponsoredPeers/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `SEARCH_QUERY_EMPTY` | The search query is empty |

## Related

[`contacts.getTopPeers`](../../method/contacts.getTopPeers/README.md) , [`contacts.toggleTopPeers`](../../method/contacts.toggleTopPeers/README.md) , [`contacts.resetTopPeerRating`](../../method/contacts.resetTopPeerRating/README.md)

## Layer history

* [Layer 201](../../layer/201/README.md) : Added
