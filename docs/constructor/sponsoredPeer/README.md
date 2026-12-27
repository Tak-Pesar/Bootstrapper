[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / sponsoredPeer

# sponsoredPeer

A sponsored peer

```tl
sponsoredPeer#c69708d3 flags:# random_id:bytes peer:Peer sponsor_info:flags.0?string additional_info:flags.1?string = SponsoredPeer;
```

* ID : `#c69708d3`
* Schema : API , Layer 233
* Added : [Layer 201](../../layer/201/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/sponsoredPeer/](https://tl.liveproto.dev/constructor/sponsoredPeer/)
* Telegram docs : [core.telegram.org/constructor/sponsoredPeer](https://core.telegram.org/constructor/sponsoredPeer)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `random_id` | `bytes` | Required | ID of the sponsored peer, to be passed to [messages.viewSponsoredMessage](../../method/messages.viewSponsoredMessage/README.md), [messages.clickSponsoredMessage](../../method/messages.clickSponsoredMessage/README.md) or [messages.reportSponsoredMessage](../../method/messages.reportSponsoredMessage/README.md) (the same methods used for sponsored messages &amp;raquo). See here for more info on random ID deduplication and [updateMessageID](../../constructor/updateMessageID/README.md) mapping |
| `peer` | [`Peer`](../../type/Peer/README.md) | Required | The sponsored peer |
| `sponsor_info` | `string` | Optional `flags.0` | If set, contains additional information about the sponsor to be shown along with the peer |
| `additional_info` | `string` | Optional `flags.1` | If set, contains additional information about the sponsored message to be shown along with the peer |

## Type

[`SponsoredPeer`](../../type/SponsoredPeer/README.md)

## Related

[`communityPeer`](../../constructor/communityPeer/README.md) , [`dialogPeer`](../../constructor/dialogPeer/README.md) , [`folderPeer`](../../constructor/folderPeer/README.md) , [`notifyPeer`](../../constructor/notifyPeer/README.md) , [`peerBlocked`](../../constructor/peerBlocked/README.md) , [`peerChannel`](../../constructor/peerChannel/README.md) , [`peerChat`](../../constructor/peerChat/README.md) , [`peerColor`](../../constructor/peerColor/README.md)

## Layer history

* [Layer 201](../../layer/201/README.md) : Added
