using UnityEngine;

public class EnemySpawner : MonoBehaviour
{
    public GameObject skeletonPrefab;
    public Transform[] spawnPoints;
    public float spawnInterval = 5f;
    public int totalToSpawn = 25;

    private int spawnedCount = 0;
    private float timer = 0f;

    void Update()
    {
        if (spawnedCount >= totalToSpawn) return;

        timer += Time.deltaTime;

        if (timer >= spawnInterval)
        {
            SpawnEnemy();
            timer = 0f;
        }
    }

    void SpawnEnemy()
    {
        Transform spawnPoint = spawnPoints[Random.Range(0, spawnPoints.Length)];
        Instantiate(skeletonPrefab, spawnPoint.position, Quaternion.identity);
        spawnedCount++;
    }
}
