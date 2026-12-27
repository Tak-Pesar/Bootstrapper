[Overview](../../README.md) / [Methods](../../methods.md) / [stories](../../methods.md#stories) / getAllReadPeerStories

# stories.getAllReadPeerStories

Obtain the latest read story ID for all peers when first logging in, returned as a list of [updateReadStories](../../constructor/updateReadStories/README.md) updates, see here for more info

```tl
stories.getAllReadPeerStories#9b5ae7f9 = Updates;
```

* ID : `#9b5ae7f9`
* Schema : API , Layer 233
* Added : [Layer 164](../../layer/164/README.md)
* LiveProto TL : [tl.liveproto.dev/method/stories.getAllReadPeerStories/](https://tl.liveproto.dev/method/stories.getAllReadPeerStories/)
* Telegram docs : [core.telegram.org/method/stories.getAllReadPeerStories](https://core.telegram.org/method/stories.getAllReadPeerStories)

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Related

[`stories.getPeerStories`](../../method/stories.getPeerStories/README.md) , [`stories.getAllStories`](../../method/stories.getAllStories/README.md) , [`stories.togglePeerStoriesHidden`](../../method/stories.togglePeerStoriesHidden/README.md) , [`stories.readStories`](../../method/stories.readStories/README.md) , [`stories.getAlbumStories`](../../method/stories.getAlbumStories/README.md) , [`stories.getPinnedStories`](../../method/stories.getPinnedStories/README.md) , [`stories.getStoriesArchive`](../../method/stories.getStoriesArchive/README.md) , [`stories.getStoriesViews`](../../method/stories.getStoriesViews/README.md)

## Layer history

* [Layer 164](../../layer/164/README.md) : Added
